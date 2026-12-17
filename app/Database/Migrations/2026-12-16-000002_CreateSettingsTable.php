<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSettingsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'         => ['type' => 'BINARY', 'constraint' => 16],
            'group_name' => ['type' => 'VARCHAR', 'constraint' => 50],
            'name'       => ['type' => 'VARCHAR', 'constraint' => 50],
            'label'      => ['type' => 'VARCHAR', 'constraint' => 100],
            'hint'       => ['type' => 'VARCHAR', 'constraint' => 191, 'null' => true],
            'type'       => ['type' => 'ENUM', 'constraint' => ['text', 'textarea', 'email', 'phone', 'url', 'image'], 'default' => 'text'],
            'value'      => ['type' => 'TEXT', 'null' => true],
            'sort_order' => ['type' => 'SMALLINT', 'unsigned' => true, 'default' => 0],
            'created_at' => ['type' => 'DATETIME'],
            'updated_at' => ['type' => 'DATETIME'],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('name');
        $this->forge->createTable('settings', false, [
            'ENGINE'          => 'InnoDB',
            'DEFAULT CHARSET' => 'utf8mb4',
            'COLLATE'         => 'utf8mb4_unicode_ci',
        ]);
    }

    public function down()
    {
        $this->forge->dropTable('settings', true);
    }
}
