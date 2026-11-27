<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePrestasiTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true],

            'title' => ['type'=>'VARCHAR','constraint'=>150],
            'slug'  => ['type'=>'VARCHAR','constraint'=>180,'unique'=>true],

            'excerpt' => ['type'=>'TEXT','null'=>true],
            'content' => ['type'=>'LONGTEXT','null'=>true],

            'category' => ['type'=>'VARCHAR','constraint'=>80,'null'=>true],   // contoh: Akademik / Non-akademik / Pendanaan
            'event_date'=> ['type'=>'DATE','null'=>true],                      // tanggal lomba/kompetisi
            'level'     => ['type'=>'VARCHAR','constraint'=>60,'null'=>true],  // contoh: Nasional/Internasional/Wilayah
            'medal'     => ['type'=>'VARCHAR','constraint'=>60,'null'=>true],  // contoh: Juara 1/Emas/Perak/Harapan 3

            'cover_image' => ['type'=>'VARCHAR','constraint'=>255,'null'=>true],

            'sort_order' => ['type'=>'INT','constraint'=>11,'default'=>0],
            'is_published' => ['type'=>'TINYINT','constraint'=>1,'default'=>1],

            'published_at' => ['type'=>'DATETIME','null'=>true],

            'created_at' => ['type'=>'DATETIME','null'=>true],
            'updated_at' => ['type'=>'DATETIME','null'=>true],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('prestasi', true);
    }

    public function down()
    {
        $this->forge->dropTable('prestasi', true);
    }
}
