<?php

namespace App\Controllers;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('logged_in')) {
            return redirect()->to('/dashboard');
        }

        return view('auth/login');
    }

    public function processLogin()
    {
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $db = \Config\Database::connect();

        $user = $db->table('users')
            ->where('email', $email)
            ->get()
            ->getRowArray();

        if (!$user || !password_verify($password, $user['password'])) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Email atau password salah.');
        }

        session()->set([
            'user_id' => $user['id'],
            'user_name' => $user['name'],
            'user_email' => $user['email'],
            'user_role' => $user['role'],
            'logged_in' => true
        ]);

        return redirect()->to('/dashboard');
    }

    public function dashboard()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $db = \Config\Database::connect();

        $data = [
            'total_mahasiswa' => $db->table('mahasiswa')->countAllResults(),
            'total_dosen' => $db->table('dosen')->countAllResults(),
            'total_prodi' => $db->table('program_studi')->countAllResults(),
            'total_matkul' => $db->table('mata_kuliah')->countAllResults(),
            'total_krs' => $db->table('krs')->countAllResults(),
            'total_users' => $db->table('users')->countAllResults()
        ];

        return view('dashboard/index', $data);
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login');
    }
}
