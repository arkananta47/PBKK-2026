<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SiakadSeeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect();
        $now = date('Y-m-d H:i:s');

        $db->table('users')->insert([
            'name' => 'Administrator',
            'email' => 'admin@siakad.com',
            'password' => password_hash('password123', PASSWORD_DEFAULT),
            'role' => 'admin',
            'created_at' => $now,
            'updated_at' => $now
        ]);

        $db->table('program_studi')->insert([
            'kode' => 'IF',
            'nama' => 'Teknik Informatika',
            'created_at' => $now,
            'updated_at' => $now
        ]);

        $db->table('users')->insert([
            'name' => 'Budi Santoso',
            'email' => 'dosen@siakad.com',
            'password' => password_hash('password123', PASSWORD_DEFAULT),
            'role' => 'dosen',
            'created_at' => $now,
            'updated_at' => $now
        ]);

        $dosenUserId = $db->insertID();

        $db->table('dosen')->insert([
            'user_id' => $dosenUserId,
            'nidn' => '0012345678',
            'program_studi_id' => 1,
            'created_at' => $now,
            'updated_at' => $now
        ]);

        $dosenId = $db->insertID();

        $db->table('users')->insert([
            'name' => 'Aqil Mahasiswa',
            'email' => 'mahasiswa@siakad.com',
            'password' => password_hash('password123', PASSWORD_DEFAULT),
            'role' => 'mahasiswa',
            'created_at' => $now,
            'updated_at' => $now
        ]);

        $mahasiswaUserId = $db->insertID();

        $db->table('mahasiswa')->insert([
            'user_id' => $mahasiswaUserId,
            'program_studi_id' => 1,
            'nim' => '5025241001',
            'angkatan' => 2025,
            'created_at' => $now,
            'updated_at' => $now
        ]);

        $db->table('mata_kuliah')->insertBatch([
            [
                'kode' => 'IF101',
                'nama' => 'Algoritma dan Pemrograman',
                'sks' => 3,
                'dosen_id' => $dosenId,
                'program_studi_id' => 1,
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'kode' => 'IF102',
                'nama' => 'Basis Data',
                'sks' => 3,
                'dosen_id' => $dosenId,
                'program_studi_id' => 1,
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'kode' => 'IF103',
                'nama' => 'Pemrograman Berbasis Kerangka Kerja',
                'sks' => 3,
                'dosen_id' => $dosenId,
                'program_studi_id' => 1,
                'created_at' => $now,
                'updated_at' => $now
            ]
        ]);
    }
}
