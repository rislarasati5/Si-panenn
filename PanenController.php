<?php

namespace App\Controllers;

// Memanggil Model yang akan digunakan
use App\Models\PanenModel;

class PanenController extends BaseController
{
    // ... (fungsi index dan create tidak perlu diubah) ...
    public function index()
    {
        $panenModel = new PanenModel();
        
        $data = [];

        if (session()->get('role') == 'admin') {
            $panenData = $panenModel
                ->select('panen.*, users.nama_lengkap')
                ->join('users', 'users.id = panen.id_user')
                ->paginate(5, 'panen');
        } else {
            $panenData = $panenModel
                ->where('id_user', session()->get('id'))
                ->paginate(5, 'panen');
        }
        
        $data['panen_data'] = $panenData;
        $data['pager'] = $panenModel->pager;

        return view('panen/index', $data);
    }

    public function create()
    {
        return view('panen/create');
    }
    
    /**
     * Menyimpan data dari formulir 'create' ke dalam database.
     */
    public function store()
    {
        $panenModel = new PanenModel();
        $data = [
            'id_user'       => session()->get('id'),
            'komoditas'     => $this->request->getPost('komoditas'),
            'jumlah'        => $this->request->getPost('jumlah'),
            'tanggal_panen' => $this->request->getPost('tanggal_panen'),
            // PERBAIKAN FINAL: Key diubah kembali menjadi 'lokasi' agar sesuai dengan database
            'lokasi'        => $this->request->getPost('lokasi'),
            'catatan'       => $this->request->getPost('catatan'),
        ];
        $panenModel->insert($data);
        return redirect()->to('/panen')->with('success', 'Data panen berhasil ditambahkan!');
    }

    /**
     * Menampilkan halaman formulir untuk mengedit data.
     */
    public function edit($id)
    {
        $panenModel = new PanenModel();
        $data['panen'] = $panenModel->find($id);
        return view('panen/edit', $data);
    }

    /**
     * Memproses dan menyimpan perubahan data dari form 'edit'.
     */
    public function update($id)
    {
        $panenModel = new PanenModel();
        $data = [
            'komoditas'     => $this->request->getPost('komoditas'),
            'jumlah'        => $this->request->getPost('jumlah'),
            'tanggal_panen' => $this->request->getPost('tanggal_panen'),
            // PERBAIKAN FINAL: Key diubah kembali menjadi 'lokasi' agar sesuai dengan database
            'lokasi'        => $this->request->getPost('lokasi'),
            'catatan'       => $this->request->getPost('catatan'),
        ];
        $panenModel->update($id, $data);
        return redirect()->to('/panen')->with('success', 'Data panen berhasil diperbarui!');
    }

    // ... (fungsi delete tidak perlu diubah) ...
    public function delete($id)
    {
        $panenModel = new PanenModel();
        $panenModel->delete($id);
        return redirect()->to('/panen')->with('success', 'Data panen berhasil dihapus!');
    }
}

