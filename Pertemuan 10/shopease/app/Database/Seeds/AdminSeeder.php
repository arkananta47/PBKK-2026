<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect();

        $email = 'admin@shopease.com';

        $existing = $db->table('users')
            ->where('email', $email)
            ->get()
            ->getRowArray();

        if ($existing) {
            echo "Admin account already exists.\n";
            return;
        }

        $db->table('users')->insert([
            'name' => 'ShopEase Administrator',
            'email' => $email,
            'password' => password_hash('Admin123!', PASSWORD_DEFAULT),
            'role' => 'admin',
            'phone' => '',
            'is_active' => 1,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        echo "Admin account created successfully.\n";
    }
}
