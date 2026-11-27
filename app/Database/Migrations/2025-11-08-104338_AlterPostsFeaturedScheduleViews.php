<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class AlterPosts_Featured_Schedule_Views extends Migration
{
    public function up()
    {
        $this->forge->addColumn('posts', [
            'is_featured'   => ['type'=>'TINYINT','constraint'=>1,'default'=>0, 'after'=>'is_published'],
            'headline_order'=> ['type'=>'INT','constraint'=>11,'default'=>0, 'after'=>'is_featured'],
            'views'         => ['type'=>'INT','constraint'=>11,'default'=>0, 'after'=>'headline_order'],
            // published_at sudah ada; gunakan utk schedule. Post ditampilkan jika is_published=1 && (published_at IS NULL || published_at<=NOW())
        ]);
    }
    public function down()
    {
        $this->forge->dropColumn('posts', ['is_featured','headline_order','views']);
    }
}
