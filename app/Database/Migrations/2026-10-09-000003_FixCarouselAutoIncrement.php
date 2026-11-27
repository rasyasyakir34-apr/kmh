<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Tabel `carousel_images` pernah dibuat manual tanpa AUTO_INCREMENT sehingga
 * kolom `id` selalu bernilai 0 dan hanya bisa menampung satu baris
 * (INSERT berikutnya gagal karena duplikat primary key).
 *
 * Migrasi ini memperbaiki kolom `id` menjadi AUTO_INCREMENT.
 */
class FixCarouselAutoIncrement extends Migration
{
    public function up()
    {
        // 1) Pindahkan baris dengan id = 0 ke id baru (max + 1) agar tidak
        //    bertabrakan dengan nilai auto increment berikutnya.
        //    Derived table dipakai supaya MySQL mengizinkan self-reference.
        $this->db->query(
            'UPDATE carousel_images AS c
             JOIN (SELECT COALESCE(MAX(id), 0) + 1 AS newid FROM carousel_images) AS m
             SET c.id = m.newid
             WHERE c.id = 0'
        );

        // 2) Jadikan kolom id AUTO_INCREMENT.
        $this->db->query(
            'ALTER TABLE carousel_images
             MODIFY id INT UNSIGNED NOT NULL AUTO_INCREMENT'
        );
    }

    public function down()
    {
        $this->db->query(
            'ALTER TABLE carousel_images
             MODIFY id INT UNSIGNED NOT NULL'
        );
    }
}
