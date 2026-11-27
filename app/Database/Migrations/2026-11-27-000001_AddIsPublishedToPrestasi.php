<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Menyelaraskan skema tabel `prestasi` dengan kode aplikasi.
 *
 * Migrasi awal membuat kolom `is_active`, sedangkan model, controller,
 * dan view memakai `is_published`. Migrasi ini menambahkan kolom yang
 * dipakai kode dan menyalin nilai dari `is_active` (bila ada).
 */
class AddIsPublishedToPrestasi extends Migration
{
    public function up()
    {
        if (! $this->db->fieldExists('is_published', 'prestasi')) {
            $this->forge->addColumn('prestasi', [
                'is_published' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 1,
                    'after'      => 'sort_order',
                ],
            ]);

            if ($this->db->fieldExists('is_active', 'prestasi')) {
                $this->db->query('UPDATE `prestasi` SET `is_published` = `is_active`');
            }
        }
    }

    public function down()
    {
        if ($this->db->fieldExists('is_published', 'prestasi')) {
            $this->forge->dropColumn('prestasi', 'is_published');
        }
    }
}
