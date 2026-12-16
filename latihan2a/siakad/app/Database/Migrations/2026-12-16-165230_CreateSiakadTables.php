<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSiakadTables extends Migration
{
    public function up()
    {
        $this->db->query("
            CREATE TABLE users (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(100) NOT NULL,
                email VARCHAR(100) NOT NULL UNIQUE,
                password VARCHAR(255) NOT NULL,
                role ENUM('admin', 'dosen', 'mahasiswa') NOT NULL DEFAULT 'mahasiswa',
                created_at DATETIME NULL,
                updated_at DATETIME NULL
            ) ENGINE=InnoDB
        ");

        $this->db->query("
            CREATE TABLE program_studi (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                kode VARCHAR(20) NOT NULL UNIQUE,
                nama VARCHAR(100) NOT NULL,
                created_at DATETIME NULL,
                updated_at DATETIME NULL
            ) ENGINE=InnoDB
        ");

        $this->db->query("
            CREATE TABLE mahasiswa (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                user_id INT UNSIGNED NOT NULL UNIQUE,
                program_studi_id INT UNSIGNED NOT NULL,
                nim VARCHAR(20) NOT NULL UNIQUE,
                angkatan YEAR NOT NULL,
                created_at DATETIME NULL,
                updated_at DATETIME NULL,
                CONSTRAINT fk_mahasiswa_user
                    FOREIGN KEY (user_id) REFERENCES users(id),
                CONSTRAINT fk_mahasiswa_prodi
                    FOREIGN KEY (program_studi_id) REFERENCES program_studi(id)
            ) ENGINE=InnoDB
        ");

        $this->db->query("
            CREATE TABLE dosen (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                user_id INT UNSIGNED NOT NULL UNIQUE,
                nidn VARCHAR(30) NOT NULL UNIQUE,
                program_studi_id INT UNSIGNED NOT NULL,
                created_at DATETIME NULL,
                updated_at DATETIME NULL,
                CONSTRAINT fk_dosen_user
                    FOREIGN KEY (user_id) REFERENCES users(id),
                CONSTRAINT fk_dosen_prodi
                    FOREIGN KEY (program_studi_id) REFERENCES program_studi(id)
            ) ENGINE=InnoDB
        ");

        $this->db->query("
            CREATE TABLE mata_kuliah (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                kode VARCHAR(20) NOT NULL UNIQUE,
                nama VARCHAR(100) NOT NULL,
                sks TINYINT UNSIGNED NOT NULL,
                dosen_id INT UNSIGNED NULL,
                program_studi_id INT UNSIGNED NOT NULL,
                created_at DATETIME NULL,
                updated_at DATETIME NULL,
                CONSTRAINT fk_matkul_dosen
                    FOREIGN KEY (dosen_id) REFERENCES dosen(id),
                CONSTRAINT fk_matkul_prodi
                    FOREIGN KEY (program_studi_id) REFERENCES program_studi(id)
            ) ENGINE=InnoDB
        ");

        $this->db->query("
            CREATE TABLE krs (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                mahasiswa_id INT UNSIGNED NOT NULL,
                tahun_ajaran VARCHAR(9) NOT NULL,
                semester ENUM('Ganjil', 'Genap') NOT NULL,
                status ENUM('Draft', 'Disetujui') NOT NULL DEFAULT 'Draft',
                created_at DATETIME NULL,
                updated_at DATETIME NULL,
                CONSTRAINT fk_krs_mahasiswa
                    FOREIGN KEY (mahasiswa_id) REFERENCES mahasiswa(id)
            ) ENGINE=InnoDB
        ");

        $this->db->query("
            CREATE TABLE krs_detail (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                krs_id INT UNSIGNED NOT NULL,
                mata_kuliah_id INT UNSIGNED NOT NULL,
                created_at DATETIME NULL,
                updated_at DATETIME NULL,
                UNIQUE KEY unique_krs_matkul (krs_id, mata_kuliah_id),
                CONSTRAINT fk_detail_krs
                    FOREIGN KEY (krs_id) REFERENCES krs(id),
                CONSTRAINT fk_detail_matkul
                    FOREIGN KEY (mata_kuliah_id) REFERENCES mata_kuliah(id)
            ) ENGINE=InnoDB
        ");

        $this->db->query("
            CREATE TABLE nilai (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                krs_detail_id INT UNSIGNED NOT NULL UNIQUE,
                nilai_angka DECIMAL(5,2) NOT NULL,
                nilai_huruf VARCHAR(2) NOT NULL,
                created_at DATETIME NULL,
                updated_at DATETIME NULL,
                CONSTRAINT fk_nilai_krs_detail
                    FOREIGN KEY (krs_detail_id) REFERENCES krs_detail(id)
            ) ENGINE=InnoDB
        ");
    }

    public function down()
    {
        $tables = [
            'nilai',
            'krs_detail',
            'krs',
            'mata_kuliah',
            'dosen',
            'mahasiswa',
            'program_studi',
            'users'
        ];

        foreach ($tables as $table) {
            $this->db->query("DROP TABLE IF EXISTS `$table`");
        }
    }
}
