<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class AuthController extends BaseController
{
    public function login()
    {
        // Jika sudah login, arahkan ke dashboard
        if (session()->get('logged_in')) {
            return redirect()->to('/');
        }

        return view('auth/login');
    }

    public function authenticate()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $userModel = new \App\Models\UserModel();
        $user = $userModel->where('username', $username)->first();

        if (!$user) {
            return redirect()->back()->withInput()->with('error', 'Username tidak ditemukan.');
        }

        if (!password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Password salah. Silakan coba lagi.');
        }

        // Set session data
        session()->set([
            'user_id'          => $user['id'],
            'username'         => $user['username'],
            'fullname'         => $user['fullname'],
            'current_role'     => $user['role'],
            'current_surveyor' => $user['fullname'],
            'logged_in'        => true,
        ]);

        // Catat aktivitas login
        \App\Models\ActivityLogModel::log('login', 'Masuk ke dalam sistem.');

        return redirect()->to('/')->with('success', 'Selamat datang, ' . $user['fullname'] . '! Anda login sebagai ' . strtoupper($user['role']) . '.');
    }

    public function logout()
    {
        // Catat aktivitas logout sebelum session dihancurkan
        \App\Models\ActivityLogModel::log('logout', 'Keluar dari sistem.');

        session()->destroy();
        return redirect()->to('/login')->with('success', 'Anda berhasil keluar dari sistem.');
    }
}
