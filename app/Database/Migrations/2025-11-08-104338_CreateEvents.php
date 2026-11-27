<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class CreateEvents extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'          => ['type'=>'INT','unsigned'=>true,'auto_increment'=>true],
            'title'       => ['type'=>'VARCHAR','constraint'=>200],
            'slug'        => ['type'=>'VARCHAR','constraint'=>220,'unique'=>true],
            'location'    => ['type'=>'VARCHAR','constraint'=>200,'null'=>true],
            'starts_at'   => ['type'=>'DATETIME'],
            'ends_at'     => ['type'=>'DATETIME','null'=>true],
            'summary'     => ['type'=>'TEXT','null'=>true],
            'created_at'  => ['type'=>'DATETIME','null'=>true],
            'updated_at'  => ['type'=>'DATETIME','null'=>true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('events');
    }
    public function down(){ $this->forge->dropTable('events'); }
}
