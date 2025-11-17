<?php

namespace App\Controllers;

use App\Models\TanamanModel;
use App\Models\PerkembanganModel;

class TanamanController extends BaseController
{
    /**
     * Menampilkan daftar tanaman.
     * Admin melihat semua, user hanya melihat miliknya.
     */
    public function index()
    {
        $tanamanModel = new TanamanModel();
        
        if (session()->get('role') == 'admin') {
            // Jika admin, ambil semua data dan gabungkan dengan nama user
            $builder = $tanamanModel->builder();
            $builder->select('tanaman.*, users.nama_lengkap');
            $builder->join('users', 'users.id = tanaman.id_user');
            // PERBAIKAN: Mengurutkan berdasarkan 'tanaman.id'
            $data['tanaman_aktif'] = $builder->where('status', 'aktif')->orderBy('tanaman.id', 'DESC')->get()->getResultArray();
        } else {
            // Jika user biasa, hanya ambil data miliknya
            // PERBAIKAN: Mengurutkan berdasarkan 'id'
            $data['tanaman_aktif'] = $tanamanModel
                ->where('id_user', session()->get('id'))
                ->where('status', 'aktif')
                ->orderBy('id', 'DESC')
                ->findAll();
        }

        // --- INI BARIS YANG DIPERBAIKI ---
        return view('tanaman/index', $data);
    }

    /**
     * Menampilkan form untuk membuat data tanam baru.
     */
    public function create()
    {
        return view('tanaman/create');
    }

    /**
     * Menyimpan data tanam baru ke database.
     */
    public function store()
    {
        $tanamanModel = new TanamanModel();
        $data = [
            'id_user'         => session()->get('id'),
            'komoditas'       => $this->request->getPost('komoditas'),
            'lokasi'          => $this->request->getPost('lokasi'),
            'tanggal_tanam'   => $this->request->getPost('tanggal_tanam'),
            'perkiraan_panen' => $this->request->getPost('perkiraan_panen'),
        ];
        $tanamanModel->insert($data);
        return redirect()->to('/tanaman')->with('success', 'Data tanam baru berhasil dicatat!');
    }

    /**
     * Menampilkan detail dan progres perkembangan satu tanaman.
     */
    public function show($id)
    {
        $tanamanModel = new TanamanModel();
        $perkembanganModel = new PerkembanganModel();
        $data['tanaman'] = $tanamanModel->find($id);
        $data['perkembangan'] = $perkembanganModel->where('id_tanaman', $id)->orderBy('minggu_ke', 'ASC')->findAll();

        $chartLabels = [];
        $chartTinggi = [];
        if (!empty($data['perkembangan'])) {
            foreach ($data['perkembangan'] as $progres) {
                $chartLabels[] = "Minggu ke-" . $progres['minggu_ke'];
                $chartTinggi[] = $progres['tinggi_tanaman_cm'];
            }
        }
        
        $data['chartLabels'] = json_encode($chartLabels);
        $data['chartTinggi'] = json_encode($chartTinggi);

        return view('tanaman/show', $data);
    }
    
    /**
     * Menampilkan form untuk menambah progres perkembangan.
     */
    public function addProgress($id_tanaman)
    {
        $data['id_tanaman'] = $id_tanaman;
        return view('tanaman/add_progress', $data);
    }

    /**
     * Menyimpan data progres perkembangan ke database.
     */
    public function storeProgress()
    {
        $perkembanganModel = new PerkembanganModel();
        $id_tanaman = $this->request->getPost('id_tanaman');
        $data = [
            'id_tanaman'        => $id_tanaman,
            'minggu_ke'         => $this->request->getPost('minggu_ke'),
            'tinggi_tanaman_cm' => $this->request->getPost('tinggi_tanaman_cm'),
            'kondisi'           => $this->request->getPost('kondisi'),
            'tanggal_catatan'   => $this->request->getPost('tanggal_catatan'),
        ];
        $perkembanganModel->insert($data);
        return redirect()->to('/tanaman/show/' . $id_tanaman)->with('success', 'Catatan perkembangan berhasil ditambahkan!');
    }

    // ===================================================================
    // == FUNGSI UNTUK EDIT DAN HAPUS ==
    // ===================================================================

    /**
     * Menampilkan form untuk mengedit data tanaman.
     * Menerima $id dari URL.
     */
    public function edit($id)
    {
        $tanamanModel = new TanamanModel();
        $data['tanaman'] = $tanamanModel->find($id);

        if (empty($data['tanaman'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Data tanaman tidak ditemukan.');
        }
        
        return view('tanaman/form_edit', $data);
    }

    /**
     * Menghapus data tanaman dari database.
     * Menerima $id dari URL.
     */
    public function hapus($id)
    {
        $tanamanModel = new TanamanModel();
        
        $data = $tanamanModel->find($id);
        
        if ($data) {
            $tanamanModel->delete($id);
            session()->setFlashdata('pesan', 'Data tanaman berhasil dihapus.');
        } else {
            session()->setFlashdata('error', 'Data tanaman tidak ditemukan.');
        }
        
        return redirect()->to('/tanaman');
    }
}
