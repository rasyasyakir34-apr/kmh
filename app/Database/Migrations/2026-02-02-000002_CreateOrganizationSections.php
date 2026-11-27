<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateOrganizationSections extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],

            'organization_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],

            'title'           => ['type' => 'VARCHAR', 'constraint' => 160],
            // slug untuk anchor / penanda unik (opsional tapi berguna)
            'slug'            => ['type' => 'VARCHAR', 'constraint' => 180],

            // isi section (bisa teks panjang / HTML)
            'content'         => ['type' => 'LONGTEXT', 'null' => true],

            'sort_order'      => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'is_active'       => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],

            'created_at'      => ['type' => 'DATETIME', 'null' => true],
            'updated_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('organization_id');
        $this->forge->addUniqueKey('slug');

        // FK (MySQL InnoDB)
        $this->forge->addForeignKey(
            'organization_id',
            'organizations',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->createTable('organization_sections', true);
    }

    public function down()
    {
        $this->forge->dropTable('organization_sections', true);
    }
}
