<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class CreateMenus extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'        => ['type'=>'INT','unsigned'=>true,'auto_increment'=>true],
            'parent_id' => ['type'=>'INT','unsigned'=>true,'null'=>true],
            'title'     => ['type'=>'VARCHAR','constraint'=>120],
            'url'       => ['type'=>'VARCHAR','constraint'=>255,'null'=>true],
            'slug'      => ['type'=>'VARCHAR','constraint'=>150,'null'=>true],
            'order_no'  => ['type'=>'INT','constraint'=>11,'default'=>0],
            'location'  => ['type'=>'ENUM','constraint'=>['header','footer'],'default'=>'header'],
            'created_at'=> ['type'=>'DATETIME','null'=>true],
            'updated_at'=> ['type'=>'DATETIME','null'=>true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('menus');
    }
    public function down() { $this->forge->dropTable('menus'); }
}
