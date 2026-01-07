<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Login extends BaseController
{
    public function index()
    {
        return view('auth/login'); // tampilkan form login
    }

    public function auth()
    {
        $session = session();
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $userModel = new UserModel();
        $user = $userModel->where('username', $username)->first();

        // karena password tidak di-hash, gunakan perbandingan biasa
        if ($user && $password === $user->password) {
            $session->set([
                'isLoggedIn' => true,
                'username'   => $user->username,
                'user_id'    => $user->id,
                'role'       => $user->role
            ]);
            return redirect()->to(base_url('/')); 
        } else {
            return redirect()
                ->to(base_url('login'))
                ->with('error', 'Username atau password salah');
        }
    }

    public function register()
{
    return view('auth/register');
}

public function saveRegister()
{
    $userModel = new UserModel();

    $data = [
        'nama_lengkap' => $this->request->getPost('nama_lengkap'),
        'username'     => $this->request->getPost('username'),
        'password'     => $this->request->getPost('password'), // plaintext untuk tugas
        'role'         => $this->request->getPost('role'),
    ];

    $userModel->insert($data);

    return redirect()->to(base_url('login/register'))
                     ->with('success', 'Akun berhasil dibuat!');
}


    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('login'));
    }
}
