<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    /**
     * Menampilkan halaman login.
     */
    public function login()
    {
        return view('login');
    }

    /**
     * Memproses data login dari form.
     */
    public function processLogin()
    {
        $session = session();
        $model = new UserModel();
        $username = $this->request->getVar('username');
        $password = $this->request->getVar('password');
        $data = $model->where('username', $username)->first();

        if ($data) {
            $pass = $data['password'];
            $verify_pass = password_verify($password, $pass);
            if ($verify_pass) {
                $ses_data = [
                    'id'        => $data['id'],
                    'username'  => $data['username'],
                    'nama_lengkap' => $data['nama_lengkap'],
                    'role'      => $data['role'],
                    'logged_in' => TRUE
                ];
                $session->set($ses_data);
                return redirect()->to('/dashboard');
            }
        }
        $session->setFlashdata('msg', 'Username atau Password Salah');
        return redirect()->to('/login');
    }

    /**
     * FUNGSI BARU: Menampilkan halaman form untuk lupa password.
     */
    public function lupaPassword()
    {
        return view('lupa_password');
    }

    /**
     * FUNGSI BARU: Memproses reset password.
     */
    public function prosesResetPassword()
    {
        // Aturan validasi
        $rules = [
            'username' => 'required',
            'password_baru' => 'required|min_length[8]',
            'konfirmasi_password' => 'required|matches[password_baru]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->to('/lupapassword')->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $username = $this->request->getPost('username');
        $userData = $userModel->where('username', $username)->first();

        // Cek apakah username ada
        if (!$userData) {
            return redirect()->to('/lupapassword')->with('error', 'Username tidak ditemukan!');
        }

        // Hash dan simpan password baru
        $passwordBaru = $this->request->getPost('password_baru');
        $data = [
            'password' => password_hash($passwordBaru, PASSWORD_DEFAULT)
        ];

        $userModel->update($userData['id'], $data);

        return redirect()->to('/login')->with('msg', 'Password Anda berhasil direset! Silakan login dengan password baru.');
    }
    
    /**
     * Menghancurkan session dan logout.
     */
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}

