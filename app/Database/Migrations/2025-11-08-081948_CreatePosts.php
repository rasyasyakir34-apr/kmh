<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePosts extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'           => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true],
            'user_id'      => ['type'=>'INT','constraint'=>11,'unsigned'=>true],
            'category_id'  => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'null'=>true], // nullable!
            'title'        => ['type'=>'VARCHAR','constraint'=>200],
            'slug'         => ['type'=>'VARCHAR','constraint'=>220,'unique'=>true],
            'excerpt'      => ['type'=>'TEXT','null'=>true],
            'content'      => ['type'=>'MEDIUMTEXT'],
            'cover_image'  => ['type'=>'VARCHAR','constraint'=>255,'null'=>true],
            'is_published' => ['type'=>'TINYINT','constraint'=>1,'default'=>1],
            'published_at' => ['type'=>'DATETIME','null'=>true],
            'created_at'   => ['type'=>'DATETIME','null'=>true],
            'updated_at'   => ['type'=>'DATETIME','null'=>true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('category_id', 'categories', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('posts');
    }

    public function down()
    {
        $this->forge->dropTable('posts');
    }
}
