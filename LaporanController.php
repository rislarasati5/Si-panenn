<?php

namespace App\Controllers;

// Panggil semua model yang dibutuhkan
use App\Models\PanenModel;
use App\Models\PenjualanModel;
// Panggil library untuk PDF dan Excel
use Dompdf\Dompdf;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class LaporanController extends BaseController
{
    public function index()
    {
        return view('laporan/index');
    }

    /**
     * PERBAIKAN: Fungsi ini sekarang diisi dengan logika untuk menampilkan preview.
     */
    public function preview()
    {
        // Ambil data dari form
        $jenisLaporan = $this->request->getPost('jenis_laporan');
        $tanggalMulai = $this->request->getPost('tanggal_mulai');
        $tanggalSelesai = $this->request->getPost('tanggal_selesai');

        // PERBAIKAN: Kirim tanggal sebagai array ke view
        $data['periode'] = [$tanggalMulai, $tanggalSelesai];

        // Logika pemilihan yang sama seperti di fungsi export
        if ($jenisLaporan == 'penjualan') {
            $penjualanModel = new PenjualanModel();
            $data['laporan'] = $penjualanModel->select('penjualan.*, panen.komoditas, users.nama_lengkap')
                ->join('panen', 'panen.id = penjualan.id_panen')
                ->join('users', 'users.id = penjualan.id_user')
                ->where('tanggal_penjualan >=', $tanggalMulai)
                ->where('tanggal_penjualan <=', $tanggalSelesai)
                ->findAll();
            
            $data['judul'] = 'Preview Laporan Penjualan';

            // Tampilkan view untuk preview penjualan
            return view('laporan/preview_penjualan', $data);

        } else { // Default ke laporan panen
            $panenModel = new PanenModel();
            $data['laporan'] = $panenModel->select('panen.*, users.nama_lengkap')
                ->join('users', 'users.id = panen.id_user')
                ->where('tanggal_panen >=', $tanggalMulai)
                ->where('tanggal_panen <=', $tanggalSelesai)
                ->findAll();
            
            $data['judul'] = 'Preview Laporan Hasil Panen';
            
            // Tampilkan view untuk preview panen
            return view('laporan/preview_panen', $data);
        }
    }

    public function exportPdf()
    {
        // Ambil data dari form
        $jenisLaporan = $this->request->getPost('jenis_laporan');
        $tanggalMulai = $this->request->getPost('tanggal_mulai');
        $tanggalSelesai = $this->request->getPost('tanggal_selesai');

        if ($jenisLaporan == 'penjualan') {
            $penjualanModel = new PenjualanModel();
            $data['laporan'] = $penjualanModel->select('penjualan.*, panen.komoditas, users.nama_lengkap')
                ->join('panen', 'panen.id = penjualan.id_panen')
                ->join('users', 'users.id = penjualan.id_user')
                ->where('tanggal_penjualan >=', $tanggalMulai)
                ->where('tanggal_penjualan <=', $tanggalSelesai)
                ->findAll();
            
            $data['judul'] = 'Laporan Penjualan';
            $data['periode'] = $tanggalMulai . ' s/d ' . $tanggalSelesai;
            $html = view('laporan/pdf_penjualan', $data);

        } else {
            $panenModel = new PanenModel();
            $data['laporan'] = $panenModel->select('panen.*, users.nama_lengkap')
                ->join('users', 'users.id = panen.id_user')
                ->where('tanggal_panen >=', $tanggalMulai)
                ->where('tanggal_panen <=', $tanggalSelesai)
                ->findAll();
            
            $data['judul'] = 'Laporan Hasil Panen';
            $data['periode'] = $tanggalMulai . ' s/d ' . $tanggalSelesai;
            $html = view('laporan/pdf_panen', $data);
        }

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        $dompdf->stream('laporan_' . $jenisLaporan . '.pdf', ['Attachment' => 0]);
    }

    public function exportExcel()
    {
        // Ambil data dari form
        $jenisLaporan = $this->request->getPost('jenis_laporan');
        $tanggalMulai = $this->request->getPost('tanggal_mulai');
        $tanggalSelesai = $this->request->getPost('tanggal_selesai');
        
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        if ($jenisLaporan == 'penjualan') {
            $penjualanModel = new PenjualanModel();
            $dataLaporan = $penjualanModel->select('penjualan.*, panen.komoditas, users.nama_lengkap')
                ->join('panen', 'panen.id = penjualan.id_panen')
                ->join('users', 'users.id = penjualan.id_user')
                ->where('tanggal_penjualan >=', $tanggalMulai)
                ->where('tanggal_penjualan <=', $tanggalSelesai)
                ->findAll();

            $sheet->setCellValue('A1', 'Laporan Penjualan');
            $sheet->setCellValue('A2', 'Periode: ' . $tanggalMulai . ' s/d ' . $tanggalSelesai);
            $sheet->setCellValue('A4', 'No');
            $sheet->setCellValue('B4', 'Tanggal');
            $sheet->setCellValue('C4', 'Komoditas');
            $sheet->setCellValue('D4', 'Jumlah (Kg)');
            $sheet->setCellValue('E4', 'Harga/Kg (Rp)');
            $sheet->setCellValue('F4', 'Total (Rp)');
            $sheet->setCellValue('G4', 'Penjual');

            $row = 5;
            foreach ($dataLaporan as $key => $item) {
                $sheet->setCellValue('A' . $row, $key + 1);
                $sheet->setCellValue('B' . $row, $item['tanggal_penjualan']);
                $sheet->setCellValue('C' . $row, $item['komoditas']);
                $sheet->setCellValue('D' . $row, $item['jumlah_kg_terjual']);
                $sheet->setCellValue('E' . $row, $item['harga_per_kg']);
                $sheet->setCellValue('F' . $row, $item['jumlah_kg_terjual'] * $item['harga_per_kg']);
                $sheet->setCellValue('G' . $row, $item['nama_lengkap']);
                $row++;
            }
        } else {
             $panenModel = new PanenModel();
             $dataLaporan = $panenModel->select('panen.*, users.nama_lengkap')
                ->join('users', 'users.id = panen.id_user')
                ->where('tanggal_panen >=', $tanggalMulai)
                ->where('tanggal_panen <=', $tanggalSelesai)
                ->findAll();
            
            $sheet->setCellValue('A1', 'Laporan Hasil Panen');
            $sheet->setCellValue('A2', 'Periode: ' . $tanggalMulai . ' s/d ' . $tanggalSelesai);
            $sheet->setCellValue('A4', 'No');
            $sheet->setCellValue('B4', 'Tanggal');
            $sheet->setCellValue('C4', 'Komoditas');
            $sheet->setCellValue('D4', 'Jumlah (Ton)');
            $sheet->setCellValue('E4', 'Lokasi');
            $sheet->setCellValue('F4', 'Pengguna');
            
            $row = 5;
            foreach ($dataLaporan as $key => $item) {
                $sheet->setCellValue('A' . $row, $key + 1);
                $sheet->setCellValue('B' . $row, $item['tanggal_panen']);
                $sheet->setCellValue('C' . $row, $item['komoditas']);
                $sheet->setCellValue('D' . $row, $item['jumlah']);
                $sheet->setCellValue('E' . $row, $item['lokasi']);
                $sheet->setCellValue('F' . $row, $item['nama_lengkap']);
                $row++;
            }
        }

        $writer = new Xlsx($spreadsheet);
        $fileName = 'laporan_' . $jenisLaporan . '.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $fileName . '"');
        $writer->save('php://output');
        exit();
    }
}

