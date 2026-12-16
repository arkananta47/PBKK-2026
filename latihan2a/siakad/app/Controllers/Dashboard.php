<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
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
}
