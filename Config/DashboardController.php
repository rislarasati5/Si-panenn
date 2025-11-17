<?php

namespace App\Controllers;

use App\Models\PanenModel; // Memanggil model yang akan kita gunakan

class DashboardController extends BaseController
{
    /**
     * Menampilkan halaman dashboard utama.
     */
    public function index()
    {
        // Membuat object dari PanenModel
        $panenModel = new PanenModel();

        // Menyiapkan array data yang akan dikirim ke view
        $data = [
            // Menghitung semua baris data di tabel panen
            'total_panen'  => $panenModel->countAllResults(),
            
            // Menjumlahkan nilai di kolom 'jumlah', jika tidak ada data maka nilainya 0
            'total_volume' => $panenModel->selectSum('jumlah')->get()->getRow()->jumlah ?? 0
        ];

        // Memuat view 'dashboard' dan mengirimkan array $data ke dalamnya
        return view('dashboard', $data);
    }
}

