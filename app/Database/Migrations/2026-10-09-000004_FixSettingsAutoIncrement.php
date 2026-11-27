<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Tabel `settings` pernah dibuat manual tanpa AUTO_INCREMENT sehingga
 * kolom `id` selalu bernilai 0 dan hanya bisa menampung satu baris
 * (INSERT setting baru gagal karena duplikat primary key).
 *
 * Migrasi ini memperbaiki kolom `id` menjadi AUTO_INCREMENT.
 */
class FixSettingsAutoIncrement extends Migration
{
    public function up()
    {
        // 1) Pindahkan baris dengan id = 0 ke id baru (max + 1).
        $this->db->query(
            'UPDATE settings AS s
             JOIN (SELECT COALESCE(MAX(id), 0) + 1 AS newid FROM settings) AS m
             SET s.id = m.newid
             WHERE s.id = 0'
        );

        // 2) Jadikan kolom id AUTO_INCREMENT.
        $this->db->query(
            'ALTER TABLE settings
             MODIFY id INT UNSIGNED NOT NULL AUTO_INCREMENT'
        );
    }

    public function down()
    {
        $this->db->query(
            'ALTER TABLE settings
             MODIFY id INT UNSIGNED NOT NULL'
        );
    }
}
