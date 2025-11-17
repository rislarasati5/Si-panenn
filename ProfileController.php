<?php

namespace App\Controllers;

use App\Models\UserModel; // Pastikan nama model Anda adalah UserModel

class ProfileController extends BaseController
{
    /**
     * Menampilkan halaman form profil mahasiswa.
     */
    public function index()
    {
        $userModel = new UserModel();
        $userId = session()->get('id'); // Ambil ID user yang sedang login

        // Ambil data user lengkap dari database
        $data['user'] = $userModel->find($userId);

        // Jika karena suatu hal user tidak ditemukan, kembalikan ke dashboard
        if (!$data['user']) {
            return redirect()->to('/dashboard')->with('error', 'User tidak ditemukan.');
        }

        // Tampilkan halaman view profil dengan data user
        return view('profil/index', $data);
    }

    /**
     * Memproses dan menyimpan pembaruan data profil mahasiswa.
     */
    public function update()
    {
        $userModel = new UserModel();
        $userId = session()->get('id');

        // Aturan validasi untuk field yang bisa diedit
        $rules = [
            'nama_lengkap'    => 'required|min_length[3]',
            // Pastikan email unik, kecuali untuk user ini sendiri
            'email'           => "required|valid_email|is_unique[users.email,id,{$userId}]",
            'nomor_handphone' => 'required|min_length[10]',
            'alamat'          => 'required',
            'tempat_lahir'    => 'required',
            'tanggal_lahir'   => 'required',
        ];
        
        // Tambahkan aturan validasi password hanya jika field password diisi
        $password = $this->request->getPost('password');
        if ($password) {
            $rules['password'] = 'required|min_length[8]';
            $rules['password_confirm'] = 'required|matches[password]';
        }

        if (!$this->validate($rules)) {
            // Jika validasi gagal, kembali ke halaman profil dengan error dan input sebelumnya
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Siapkan data yang akan diupdate di database
        $data = [
            'nama_lengkap'    => $this->request->getPost('nama_lengkap'),
            'email'           => $this->request->getPost('email'),
            'tempat_lahir'    => $this->request->getPost('tempat_lahir'),
            'tanggal_lahir'   => $this->request->getPost('tanggal_lahir'),
            'jenis_kelamin'   => $this->request->getPost('jenis_kelamin'),
            'nomor_handphone' => $this->request->getPost('nomor_handphone'),
            'alamat'          => $this->request->getPost('alamat'),
            'agama'           => $this->request->getPost('agama'),
        ];
        
        // Jika password baru diisi, hash password tersebut dan tambahkan ke data update
        if ($password) {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        // Lakukan update ke database
        $userModel->update($userId, $data);
        
        // Perbarui juga data di sesi agar nama di navbar ikut berubah secara real-time
        session()->set('nama_lengkap', $data['nama_lengkap']);

        // Kembali ke halaman profil dengan pesan sukses
        return redirect()->to('/profil')->with('success', 'Profil berhasil diperbarui!');
    }
}

