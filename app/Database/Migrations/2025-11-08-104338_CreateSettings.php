<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class CreateSettings extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'      => ['type'=>'INT','unsigned'=>true,'auto_increment'=>true],
            'key'     => ['type'=>'VARCHAR','constraint'=>120,'unique'=>true],
            'value'   => ['type'=>'TEXT','null'=>true], // JSON string, contoh untuk widget manager, alamat, kontak, dsb.
            'created_at'=> ['type'=>'DATETIME','null'=>true],
            'updated_at'=> ['type'=>'DATETIME','null'=>true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('settings');
    }
    public function down(){ $this->forge->dropTable('settings'); }
}
