<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateOrganizations extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],

            // kategori: MPM/BEM/UKM/HMJ/dll
            'type'       => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'UKM'],

            'name'       => ['type' => 'VARCHAR', 'constraint' => 120],
            'slug'       => ['type' => 'VARCHAR', 'constraint' => 140],

            'description'=> ['type' => 'TEXT', 'null' => true],

            // optional tambahan profil
            'vision'     => ['type' => 'TEXT', 'null' => true],
            'mission'    => ['type' => 'TEXT', 'null' => true],
            'instagram'  => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'website'    => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],

            'logo'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],

            'sort_order' => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'is_active'  => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],

            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('slug');
        $this->forge->createTable('organizations', true);
    }

    public function down()
    {
        $this->forge->dropTable('organizations', true);
    }
}
