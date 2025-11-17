<?php

namespace App\Controllers\Admin; // Namespace untuk controller di dalam sub-folder

use App\Controllers\BaseController;
use App\Models\UserModel; // Panggil UserModel

class UsersController extends BaseController
{
    /**
     * READ: Menampilkan daftar semua pengguna.
     */
    public function index()
    {
        $userModel = new UserModel();
        $data['users'] = $userModel->findAll(); // Ambil semua data pengguna

        // Kirim data ke view di dalam folder admin/users
        return view('admin/users/index', $data);
    }

    /**
     * CREATE (Bagian 1): Menampilkan form tambah pengguna.
     */
    public function create()
    {
        return view('admin/users/create');
    }

    /**
     * CREATE (Bagian 2): Menyimpan pengguna baru ke database.
     */
    public function store()
    {
        $userModel = new UserModel();

        // PERBAIKAN: Menambahkan field data akademik baru
        $data = [
            'nama_lengkap'  => $this->request->getPost('nama_lengkap'),
            'username'      => $this->request->getPost('username'),
            'role'          => $this->request->getPost('role'),
            'password'      => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'npm'           => $this->request->getPost('npm'),
            'program_studi' => $this->request->getPost('program_studi'),
            'jurusan'       => $this->request->getPost('jurusan'),
        ];

        $userModel->insert($data);

        return redirect()->to('/admin/users')->with('success', 'Pengguna baru berhasil ditambahkan!');
    }

    /**
     * UPDATE (Bagian 1): Menampilkan form edit pengguna.
     */
    public function edit($id)
    {
        $userModel = new UserModel();
        $data['user'] = $userModel->find($id);

        return view('admin/users/edit', $data);
    }

    /**
     * UPDATE (Bagian 2): Memproses perubahan data pengguna.
     */
    public function update($id)
    {
        $userModel = new UserModel();
        $password = $this->request->getPost('password');

        // PERBAIKAN: Menambahkan field data akademik baru saat update
        $data = [
            'nama_lengkap'  => $this->request->getPost('nama_lengkap'),
            'username'      => $this->request->getPost('username'),
            'role'          => $this->request->getPost('role'),
            'npm'           => $this->request->getPost('npm'),
            'program_studi' => $this->request->getPost('program_studi'),
            'jurusan'       => $this->request->getPost('jurusan'),
        ];

        // Hanya update password jika field password diisi
        if (!empty($password)) {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $userModel->update($id, $data);

        return redirect()->to('/admin/users')->with('success', 'Data pengguna berhasil diperbarui!');
    }

    /**
     * DELETE: Menghapus pengguna dari database.
     */
    public function delete($id)
    {
        // Pencegahan agar admin tidak bisa menghapus dirinya sendiri
        if (session()->get('id') == $id) {
            return redirect()->to('/admin/users')->with('error', 'Anda tidak dapat menghapus akun Anda sendiri!');
        }

        $userModel = new UserModel();
        $userModel->delete($id);

        return redirect()->to('/admin/users')->with('success', 'Pengguna berhasil dihapus!');
    }
}

