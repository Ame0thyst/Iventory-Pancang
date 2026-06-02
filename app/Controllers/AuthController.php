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

    public function forgotPassword()
    {
        // Jika sudah login, arahkan ke dashboard
        if (session()->get('logged_in')) {
            return redirect()->to('/');
        }

        return view('auth/forgot_password');
    }

    public function requestPasswordReset()
    {
        // Jika sudah login, arahkan ke dashboard
        if (session()->get('logged_in')) {
            return redirect()->to('/');
        }

        $rules = [
            'username' => 'required|min_length[3]|max_length[100]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Isi username yang valid.');
        }

        $username = (string) $this->request->getPost('username');
        $userModel = new \App\Models\UserModel();
        $user = $userModel->where('username', $username)->first();

        if ($user) {
            \App\Models\ActivityLogModel::log('request_password_reset', 'Permintaan reset password untuk username: ' . $username);
        }

        return redirect()->to('/login')->with('success', 'Jika username terdaftar, permintaan reset telah diterima. Silakan hubungi Supervisor untuk reset password.');
    }

    public function changePassword()
    {
        return view('auth/change_password');
    }

    public function updatePassword()
    {
        $session = session();
        $userId = $session->get('user_id');

        if (empty($userId)) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $rules = [
            'current_password' => 'required|min_length[1]',
            'new_password' => 'required|min_length[6]|max_length[255]',
            'confirm_password' => 'required|matches[new_password]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $currentPassword = (string) $this->request->getPost('current_password');
        $newPassword = (string) $this->request->getPost('new_password');

        $userModel = new \App\Models\UserModel();
        $user = $userModel->find($userId);
        if (!$user) {
            $session->destroy();
            return redirect()->to('/login')->with('error', 'Akun tidak ditemukan. Silakan login ulang.');
        }

        if (!password_verify($currentPassword, $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Password saat ini salah.');
        }

        if (password_verify($newPassword, $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Password baru harus berbeda dari password saat ini.');
        }

        $updated = $userModel->update($userId, [
            'password' => password_hash($newPassword, PASSWORD_DEFAULT),
        ]);

        if (!$updated) {
            return redirect()->back()->withInput()->with('error', 'Gagal mengubah password. Silakan coba lagi.');
        }

        $session->regenerate(true);
        \App\Models\ActivityLogModel::log('change_password', 'Mengubah password akun sendiri.');

        return redirect()->to('/account/password')->with('success', 'Password berhasil diperbarui.');
    }
}
