<?php

namespace App\Controllers;

class Auth extends BaseController
{
    public function index()
    {
        if (session()->get('logged_in')) {
            return redirect()->to('/dashboard');
        }

        return view('auth/login');
    }

    public function login()
    {
        $email = trim((string) $this->request->getPost('email'));
        $password = (string) $this->request->getPost('password');

        $user = \Config\Database::connect()
            ->table('users')
            ->where('email', $email)
            ->get()
            ->getRowArray();

        if (!$user || !password_verify($password, $user['password'])) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Email atau password tidak sesuai.');
        }

        if (!in_array($user['role'], ['admin', 'kasir'], true)) {
            return redirect()->back()
                ->with('error', 'Role pengguna tidak dikenali.');
        }

        session()->regenerate();

        session()->set([
            'logged_in' => true,
            'user_id' => $user['id'],
            'user_name' => $user['name'],
            'user_role' => $user['role']
        ]);

        return redirect()->to('/dashboard')
            ->with('success', 'Selamat datang, ' . $user['name'] . '!');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login')
            ->with('success', 'Anda berhasil logout.');
    }
}
