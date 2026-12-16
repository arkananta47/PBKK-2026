<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateLaundryFlowTables extends Migration
{
    public function up()
    {
        $this->db->query("
            CREATE TABLE users (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(100) NOT NULL,
                email VARCHAR(100) NOT NULL UNIQUE,
                password VARCHAR(255) NOT NULL,
                role ENUM('admin', 'kasir') NOT NULL DEFAULT 'kasir',
                created_at DATETIME NULL,
                updated_at DATETIME NULL
            ) ENGINE=InnoDB
        ");

        $this->db->query("
            CREATE TABLE customers (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(100) NOT NULL,
                phone VARCHAR(20) NOT NULL,
                address TEXT NULL,
                created_at DATETIME NULL,
                updated_at DATETIME NULL
            ) ENGINE=InnoDB
        ");

        $this->db->query("
            CREATE TABLE services (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(100) NOT NULL,
                price_per_kg DECIMAL(12,2) NOT NULL,
                description TEXT NULL,
                created_at DATETIME NULL,
                updated_at DATETIME NULL
            ) ENGINE=InnoDB
        ");

        $this->db->query("
            CREATE TABLE orders (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                invoice_number VARCHAR(30) NOT NULL UNIQUE,
                customer_id INT UNSIGNED NOT NULL,
                service_id INT UNSIGNED NOT NULL,
                user_id INT UNSIGNED NOT NULL,
                weight DECIMAL(8,2) NOT NULL,
                price_per_kg DECIMAL(12,2) NOT NULL,
                total_price DECIMAL(12,2) NOT NULL,
                laundry_status ENUM(
                    'Menunggu',
                    'Dicuci',
                    'Dikeringkan',
                    'Disetrika',
                    'Siap Diambil',
                    'Selesai'
                ) NOT NULL DEFAULT 'Menunggu',
                payment_status ENUM('Belum Dibayar', 'Lunas')
                    NOT NULL DEFAULT 'Belum Dibayar',
                received_at DATETIME NOT NULL,
                estimated_completion DATE NULL,
                created_at DATETIME NULL,
                updated_at DATETIME NULL,
                CONSTRAINT fk_order_customer
                    FOREIGN KEY (customer_id) REFERENCES customers(id),
                CONSTRAINT fk_order_service
                    FOREIGN KEY (service_id) REFERENCES services(id),
                CONSTRAINT fk_order_user
                    FOREIGN KEY (user_id) REFERENCES users(id)
            ) ENGINE=InnoDB
        ");
    }

    public function down()
    {
        $tables = [
            'orders',
            'services',
            'customers',
            'users'
        ];

        foreach ($tables as $table) {
            $this->db->query("DROP TABLE IF EXISTS `$table`");
        }
    }
}
