<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Tabel `banners` sebelumnya dibuat manual di server sehingga tidak ada
 * di riwayat migrasi (fresh install `spark migrate` akan gagal saat
 * BannerController dipakai). Migrasi ini mendefinisikannya secara resmi.
 *
 * createTable('banners', true) memakai IF NOT EXISTS, jadi aman dijalankan
 * pada database yang tabel `banners`-nya sudah ada.
 */
class CreateBanners extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'title'        => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'caption'      => ['type' => 'TEXT', 'null' => true],
            'image'        => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'url'          => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'is_active'    => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'sort_order'   => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'published_at' => ['type' => 'DATETIME', 'null' => true],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('banners', true);
    }

    public function down()
    {
        $this->forge->dropTable('banners', true);
    }
}
