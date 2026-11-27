<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Tabel `users` pernah dibuat manual tanpa PRIMARY KEY / AUTO_INCREMENT dan
 * tanpa UNIQUE pada `email`, sehingga muncul baris duplikat dan UPDATE/DELETE
 * berdasarkan `id` tidak dapat diandalkan (mengenai banyak baris sekaligus).
 *
 * Migrasi ini membangun ulang tabel: dedupe berdasarkan email, lalu menambah
 * PRIMARY KEY (id, AUTO_INCREMENT) dan UNIQUE KEY (email).
 *
 * Aman dijalankan pada instalasi yang sudah sehat (langsung keluar).
 */
class FixUsersPrimaryKey extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();

        if (! $db->tableExists('users')) {
            return;
        }

        $pk  = $db->query("SHOW KEYS FROM `users` WHERE Key_name = 'PRIMARY'")->getRowArray();
        $dup = $db->query('SELECT COUNT(*) AS c FROM (SELECT email FROM `users` GROUP BY email HAVING COUNT(*) > 1) t')
                  ->getRowArray();
        $dup = (int) ($dup['c'] ?? 0);

        if ($pk && $dup === 0) {
            // Struktur sudah benar; pastikan AUTO_INCREMENT aktif.
            $col = $db->query("SHOW COLUMNS FROM `users` LIKE 'id'")->getRowArray();
            if ($col && stripos((string) ($col['Extra'] ?? ''), 'auto_increment') === false) {
                $db->query('ALTER TABLE `users` MODIFY `id` INT UNSIGNED NOT NULL AUTO_INCREMENT');
            }
            return;
        }

        // Bangun ulang tabel dengan struktur yang benar (dedupe per email).
        $db->query('DROP TABLE IF EXISTS `users_fixed`');
        $db->query("CREATE TABLE `users_fixed` (
            `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `name` VARCHAR(120) NOT NULL,
            `email` VARCHAR(190) NOT NULL,
            `password` VARCHAR(255) NOT NULL,
            `role` ENUM('admin','wadir','mahasiswa') DEFAULT 'admin',
            `created_at` DATETIME NULL,
            `updated_at` DATETIME NULL,
            PRIMARY KEY (`id`),
            UNIQUE KEY `email` (`email`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        $db->query('INSERT INTO `users_fixed` (`name`,`email`,`password`,`role`,`created_at`,`updated_at`)
            SELECT ANY_VALUE(`name`), `email`, ANY_VALUE(`password`), ANY_VALUE(`role`), MIN(`created_at`), MAX(`updated_at`)
            FROM `users` GROUP BY `email`');

        $db->query('DROP TABLE `users`');
        $db->query('RENAME TABLE `users_fixed` TO `users`');
    }

    public function down()
    {
        // Tidak ada pembalikan otomatis: data pengguna sudah dinormalisasi.
    }
}
