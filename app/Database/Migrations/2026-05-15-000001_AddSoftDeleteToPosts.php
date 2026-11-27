<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Tambah kolom deleted_at ke tabel posts untuk soft delete.
 * Juga tambah kolom views jika belum ada (dari migration sebelumnya).
 */
class AddSoftDeleteToPosts extends Migration
{
    public function up()
    {
        // Tambah deleted_at untuk soft delete
        $this->forge->addColumn('posts', [
            'deleted_at' => [
                'type'       => 'DATETIME',
                'null'       => true,
                'default'    => null,
                'after'      => 'updated_at',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('posts', 'deleted_at');
    }
}
