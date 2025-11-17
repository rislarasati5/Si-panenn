<?php

namespace App\Controllers;

// Pastikan semua Model yang dibutuhkan sudah dipanggil
use App\Models\PanenModel;
use App\Models\PenjualanModel;
use App\Models\TanamanModel;

class DashboardController extends BaseController
{
    public function index()
    {
        // Inisialisasi semua model
        $panenModel = new PanenModel();
        $penjualanModel = new PenjualanModel();
        $tanamanModel = new TanamanModel();

        $userId = session()->get('id');
        $userRole = session()->get('role');

        // Siapkan variabel untuk menampung data
        $totalDataPanen = 0;
        $totalVolumePanen = 0;
        $totalPendapatan = 0;
        $tanamanAktif = 0;
        $grafik_pendapatan = [];
        $komposisi_komoditas = []; // Variabel baru untuk grafik donat
        $aktivitas_terbaru = []; // Variabel baru untuk tabel aktivitas

        if ($userRole == 'admin') {
            // ===========================================
            // LOGIKA UNTUK ADMIN (MELIHAT SEMUA DATA)
            // ===========================================

            // 1. Data untuk Kartu KPI
            $totalDataPanen = $panenModel->countAllResults();
            $totalVolumePanen = $panenModel->selectSum('jumlah')->get()->getRow()->jumlah ?? 0;
            $tanamanAktif = $tanamanModel->where('status', 'aktif')->countAllResults();
            $totalPendapatanData = $penjualanModel->select("SUM(jumlah_kg_terjual * harga_per_kg) as total")->get()->getRow();
            $totalPendapatan = $totalPendapatanData->total ?? 0;

            // 2. Data untuk Grafik Pendapatan (semua user)
            for ($i = 5; $i >= 0; $i--) {
                $bulan = date('Y-m', strtotime("-$i months"));
                $namaBulan = date('M Y', strtotime("-$i months"));
                $pendapatan = $penjualanModel->select("SUM(jumlah_kg_terjual * harga_per_kg) as total")->like('tanggal_penjualan', $bulan, 'after')->get()->getRow()->total ?? 0;
                $grafik_pendapatan[$namaBulan] = $pendapatan;
            }

            // 3. Data untuk Grafik Komposisi Komoditas (semua user)
            $komposisiData = $panenModel->select('komoditas, COUNT(id) as total')->groupBy('komoditas')->findAll();
            foreach ($komposisiData as $item) {
                $komposisi_komoditas[$item['komoditas']] = $item['total'];
            }

            // 4. Data untuk Aktivitas Terbaru (semua user)
            $aktivitas_terbaru = $panenModel->select('panen.*, users.nama_lengkap')->join('users', 'users.id = panen.id_user')->orderBy('tanggal_panen', 'DESC')->limit(5)->findAll();

        } else {
            // ==================================================
            // LOGIKA UNTUK USER BIASA (HANYA MELIHAT DATA PRIBADI)
            // ==================================================

            // 1. Data untuk Kartu KPI
            $totalDataPanen = $panenModel->where('id_user', $userId)->countAllResults();
            $totalVolumePanen = $panenModel->where('id_user', $userId)->selectSum('jumlah')->get()->getRow()->jumlah ?? 0;
            $tanamanAktif = $tanamanModel->where('id_user', $userId)->where('status', 'aktif')->countAllResults();
            $totalPendapatanData = $penjualanModel->where('id_user', $userId)->select("SUM(jumlah_kg_terjual * harga_per_kg) as total")->get()->getRow();
            $totalPendapatan = $totalPendapatanData->total ?? 0;

            // 2. Data untuk Grafik Pendapatan (hanya user ini)
            for ($i = 5; $i >= 0; $i--) {
                $bulan = date('Y-m', strtotime("-$i months"));
                $namaBulan = date('M Y', strtotime("-$i months"));
                $pendapatan = $penjualanModel->select("SUM(jumlah_kg_terjual * harga_per_kg) as total")->where('id_user', $userId)->like('tanggal_penjualan', $bulan, 'after')->get()->getRow()->total ?? 0;
                $grafik_pendapatan[$namaBulan] = $pendapatan;
            }
            
            // 3. Data untuk Grafik Komposisi Komoditas (hanya user ini)
            $komposisiData = $panenModel->select('komoditas, COUNT(id) as total')->where('id_user', $userId)->groupBy('komoditas')->findAll();
             foreach ($komposisiData as $item) {
                $komposisi_komoditas[$item['komoditas']] = $item['total'];
            }

            // 4. Data untuk Aktivitas Terbaru (hanya user ini)
            $aktivitas_terbaru = $panenModel->where('id_user', $userId)->orderBy('tanggal_panen', 'DESC')->limit(5)->findAll();
        }

        // Menyatukan semua data ke dalam satu array untuk dikirim ke view
        $data = [
            'total_pendapatan'      => $totalPendapatan,
            'total_volume_panen'    => $totalVolumePanen,
            'total_data_panen'      => $totalDataPanen,
            'tanaman_aktif'         => $tanamanAktif,
            'grafik_pendapatan'     => $grafik_pendapatan,
            'komposisi_komoditas'   => $komposisi_komoditas,
            'aktivitas_terbaru'     => $aktivitas_terbaru,
        ];
        
        // Pastikan nama view Anda adalah 'dashboard/index'
        return view('dashboard/index', $data);
    }
}

