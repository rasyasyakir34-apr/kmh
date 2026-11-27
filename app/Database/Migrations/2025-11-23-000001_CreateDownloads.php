<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateDownloads extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'           => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true],
            'title'        => ['type'=>'VARCHAR','constraint'=>200],
            'slug'         => ['type'=>'VARCHAR','constraint'=>220,'unique'=>true],
            'description'  => ['type'=>'TEXT','null'=>true],
            'file_name'    => ['type'=>'VARCHAR','constraint'=>255],
            'file_path'    => ['type'=>'VARCHAR','constraint'=>255], // relative path from WRITEPATH
            'mime'         => ['type'=>'VARCHAR','constraint'=>100],
            'size'         => ['type'=>'INT','constraint'=>11,'default'=>0],
            'is_published' => ['type'=>'TINYINT','constraint'=>1,'default'=>1],
            'created_at'   => ['type'=>'DATETIME','null'=>true],
            'updated_at'   => ['type'=>'DATETIME','null'=>true],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('downloads', true);
    }

    public function down()
    {
        $this->forge->dropTable('downloads', true);
    }
}
