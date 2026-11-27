<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateGalleries extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'           => ['type'=>'INT','unsigned'=>true,'auto_increment'=>true],
            'title'        => ['type'=>'VARCHAR','constraint'=>200],
            'slug'         => ['type'=>'VARCHAR','constraint'=>220,'unique'=>true],
            'caption'      => ['type'=>'TEXT','null'=>true],
            'image_path'   => ['type'=>'VARCHAR','constraint'=>255],
            'is_published' => ['type'=>'TINYINT','constraint'=>1,'default'=>1],
            'created_at'   => ['type'=>'DATETIME','null'=>true],
            'updated_at'   => ['type'=>'DATETIME','null'=>true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('galleries', true);
    }

    public function down()
    {
        $this->forge->dropTable('galleries', true);
    }
}
