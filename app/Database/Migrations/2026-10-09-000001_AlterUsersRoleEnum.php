<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Menyelaraskan ENUM `users.role` dengan kode aplikasi.
 *
 * Migrasi awal (2025-11-08-081946_CreateUsers.php) membuat:
 *     ENUM('admin','author')
 * padahal AuthController / UserModel / AuthFilter memakai:
 *     admin, wadir, mahasiswa
 *
 * Migrasi ini:
 *   1. Memetakan nilai lama yang tidak dikenal -> 'admin' (agar ALTER tidak gagal),
 *   2. Mengubah definisi kolom menjadi ENUM('admin','wadir','mahasiswa').
 *
 * Aman dijalankan pada instalasi lama (data existing dipertahankan).
 */
class AlterUsersRoleEnum extends Migration
{
    private const NEW_ENUM = ['admin', 'wadir', 'mahasiswa'];
    private const OLD_ENUM = ['admin', 'author'];

    public function up()
    {
        $db = \Config\Database::connect();

        if (! $db->tableExists('users')) {
            return; // tidak ada tabel -> tidak ada yang perlu diubah
        }

        // 1) Normalisasi nilai lama yang tidak ada di enum baru.
        $allowed = "'" . implode("','", self::NEW_ENUM) . "'";
        $db->query("UPDATE `users` SET `role` = 'admin' WHERE `role` IS NULL OR `role` NOT IN ({$allowed})");

        // 2) Ubah struktur ENUM.
        $this->forge->modifyColumn('users', [
            'role' => [
                'type'       => 'ENUM',
                'constraint' => self::NEW_ENUM,
                'default'    => 'admin',
            ],
        ]);
    }

    public function down()
    {
        $db = \Config\Database::connect();

        if (! $db->tableExists('users')) {
            return;
        }

        $allowed = "'" . implode("','", self::OLD_ENUM) . "'";
        $db->query("UPDATE `users` SET `role` = 'admin' WHERE `role` IS NULL OR `role` NOT IN ({$allowed})");

        $this->forge->modifyColumn('users', [
            'role' => [
                'type'       => 'ENUM',
                'constraint' => self::OLD_ENUM,
                'default'    => 'admin',
            ],
        ]);
    }
}
