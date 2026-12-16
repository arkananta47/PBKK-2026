<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class LaundryFlowSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $this->db->table('users')->insert([
            'name' => 'Administrator',
            'email' => 'admin@laundryflow.com',
            'password' => password_hash('password123', PASSWORD_DEFAULT),
            'role' => 'admin',
            'created_at' => $now,
            'updated_at' => $now
        ]);

        $this->db->table('users')->insert([
            'name' => 'Kasir Laundry',
            'email' => 'kasir@laundryflow.com',
            'password' => password_hash('password123', PASSWORD_DEFAULT),
            'role' => 'kasir',
            'created_at' => $now,
            'updated_at' => $now
        ]);

        $this->db->table('customers')->insertBatch([
            [
                'name' => 'Aqil',
                'phone' => '081234567890',
                'address' => 'Surabaya',
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'name' => 'Budi',
                'phone' => '081234567891',
                'address' => 'Sidoarjo',
                'created_at' => $now,
                'updated_at' => $now
            ]
        ]);

        $this->db->table('services')->insertBatch([
            [
                'name' => 'Cuci Kering',
                'price_per_kg' => 5000,
                'description' => 'Layanan cuci dan pengeringan pakaian',
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'name' => 'Cuci Setrika',
                'price_per_kg' => 7000,
                'description' => 'Layanan cuci, pengeringan, dan setrika',
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'name' => 'Setrika Saja',
                'price_per_kg' => 4000,
                'description' => 'Layanan setrika pakaian',
                'created_at' => $now,
                'updated_at' => $now
            ]
        ]);
    }
}
