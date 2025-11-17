<?php

namespace App\Controllers;

use App\Models\PanenModel;
use App\Models\PenjualanModel;

class PenjualanController extends BaseController
{
    /**
     * Menampilkan daftar penjualan dengan data gabungan.
     */
    public function index()
    {
        $penjualanModel = new PenjualanModel();
        $builder = $penjualanModel->builder();

        // PERBAIKAN: Menghitung total_pendapatan secara dinamis
        $builder->select('
            penjualan.id, 
            penjualan.catatan,
            panen.komoditas, 
            users.nama_lengkap as nama_penjual,
            penjualan.jumlah_kg_terjual as stok_terjual,
            penjualan.harga_per_kg as harga_kg,
            (penjualan.jumlah_kg_terjual * penjualan.harga_per_kg) as total_pendapatan,
            penjualan.tanggal_penjualan as tanggal_jual
        ');
        
        $builder->join('panen', 'panen.id = penjualan.id_panen');
        $builder->join('users', 'users.id = penjualan.id_user');

        if (session()->get('role') != 'admin') {
            $builder->where('penjualan.id_user', session()->get('id'));
        }

        $data['penjualan_data'] = $builder->orderBy('penjualan.id', 'DESC')->get()->getResultArray();
        
        return view('penjualan/index', $data);
    }

    /**
     * Menampilkan form untuk mencatat penjualan baru.
     */
    public function create()
    {
        $panenModel = new PanenModel();
        if (session()->get('role') == 'admin') {
            $data['panen_list'] = $panenModel->findAll();
        } else {
            $data['panen_list'] = $panenModel->where('id_user', session()->get('id'))->findAll();
        }
        return view('penjualan/create', $data);
    }

    /**
     * Menyimpan data penjualan baru ke database.
     */
    public function store()
    {
        $penjualanModel = new PenjualanModel();
        
        $data = [
            'id_user'           => session()->get('id'),
            'id_panen'          => $this->request->getPost('id_panen'),
            'jumlah_kg_terjual' => $this->request->getPost('jumlah_kg_terjual'),
            'harga_per_kg'      => $this->request->getPost('harga_per_kg'),
            // PERBAIKAN: total_pendapatan tidak perlu disimpan, akan dihitung otomatis
            'tanggal_penjualan' => $this->request->getPost('tanggal_penjualan'),
            'catatan'           => $this->request->getPost('catatan'),
        ];
        $penjualanModel->insert($data);
        return redirect()->to('/penjualan')->with('success', 'Data penjualan berhasil ditambahkan!');
    }

    /**
     * Menampilkan form untuk mengedit data penjualan.
     */
    public function edit($id)
    {
        $penjualanModel = new PenjualanModel();
        $data['penjualan'] = $penjualanModel->find($id);

        $panenModel = new PanenModel();
         if (session()->get('role') == 'admin') {
            $data['panen_list'] = $panenModel->findAll();
        } else {
            $data['panen_list'] = $panenModel->where('id_user', session()->get('id'))->findAll();
        }

        return view('penjualan/edit', $data);
    }

    /**
     * Memproses pembaruan data penjualan.
     */
    public function update($id)
    {
        $penjualanModel = new PenjualanModel();
        
        $data = [
            'id_panen'          => $this->request->getPost('id_panen'),
            'jumlah_kg_terjual' => $this->request->getPost('jumlah_kg_terjual'),
            'harga_per_kg'      => $this->request->getPost('harga_per_kg'),
             // PERBAIKAN: total_pendapatan tidak perlu disimpan, akan dihitung otomatis
            'tanggal_penjualan' => $this->request->getPost('tanggal_penjualan'),
            'catatan'           => $this->request->getPost('catatan'),
        ];
        $penjualanModel->update($id, $data);
        return redirect()->to('/penjualan')->with('success', 'Data penjualan berhasil diperbarui!');
    }

    /**
     * Menghapus data penjualan.
     */
    public function delete($id)
    {
        $penjualanModel = new PenjualanModel();
        $penjualanModel->delete($id);
        return redirect()->to('/penjualan')->with('success', 'Data penjualan berhasil dihapus!');
    }
}

