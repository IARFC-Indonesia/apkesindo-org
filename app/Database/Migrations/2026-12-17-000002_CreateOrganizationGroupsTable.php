<?php

namespace App\Database\Migrations;

use App\Libraries\Uuid;
use CodeIgniter\Database\Migration;

/**
 * Memindahkan organization_positions.group_name ke tabel sendiri agar kelompok bisa dikelola admin.
 */
class CreateOrganizationGroupsTable extends Migration
{
    /** Urutan tampil kelompok sebelum ada tabel ini. */
    private const INITIAL_ORDER = ['Dewan', 'Pengurus Inti', 'Ketua Bidang'];

    public function up()
    {
        $this->forge->addField([
            'id'            => ['type' => 'BINARY', 'constraint' => 16],
            'name'          => ['type' => 'VARCHAR', 'constraint' => 100],
            'cards_per_row' => ['type' => 'TINYINT', 'unsigned' => true, 'default' => 3, 'comment' => 'Jumlah kartu per baris di layar besar'],
            'sort_order'    => ['type' => 'SMALLINT', 'unsigned' => true, 'default' => 0],
            'created_at'    => ['type' => 'DATETIME'],
            'updated_at'    => ['type' => 'DATETIME'],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('name');
        $this->forge->createTable('organization_groups', false, [
            'ENGINE'          => 'InnoDB',
            'DEFAULT CHARSET' => 'utf8mb4',
            'COLLATE'         => 'utf8mb4_unicode_ci',
        ]);

        $this->forge->addColumn('organization_positions', [
            'group_id' => ['type' => 'BINARY', 'constraint' => 16, 'null' => true, 'after' => 'id'],
        ]);

        $used  = array_column($this->db->table('organization_positions')->distinct()->select('group_name')->orderBy('group_name')->get()->getResultArray(), 'group_name');
        $names = [...array_intersect(self::INITIAL_ORDER, $used), ...array_diff($used, self::INITIAL_ORDER)];
        $now   = date('Y-m-d H:i:s');

        foreach ($names as $i => $name) {
            $id = Uuid::toSql(Uuid::v7());

            $this->db->table('organization_groups')->insert([
                'id'            => $id,
                'name'          => $name,
                'cards_per_row' => $name === 'Pengurus Inti' ? 2 : 3,
                'sort_order'    => $i + 1,
                'created_at'    => $now,
                'updated_at'    => $now,
            ]);
            $this->db->table('organization_positions')->where('group_name', $name)->update(['group_id' => $id]);
        }

        $this->forge->modifyColumn('organization_positions', [
            'group_id' => ['type' => 'BINARY', 'constraint' => 16, 'null' => false],
        ]);
        $this->forge->dropKey('organization_positions', 'group_name_sort_order', false);
        $this->forge->dropColumn('organization_positions', 'group_name');
        $this->forge->addKey(['group_id', 'sort_order'], false, false, 'group_id_sort_order');
        $this->forge->addForeignKey('group_id', 'organization_groups', 'id', 'CASCADE', 'RESTRICT', 'organization_positions_group_id_foreign');
        $this->forge->processIndexes('organization_positions');
    }

    public function down()
    {
        $this->forge->addColumn('organization_positions', [
            'group_name' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => false, 'default' => '', 'after' => 'id'],
        ]);
        $this->db->query('UPDATE organization_positions p JOIN organization_groups g ON g.id = p.group_id SET p.group_name = g.name');

        $this->forge->dropForeignKey('organization_positions', 'organization_positions_group_id_foreign');
        $this->forge->dropKey('organization_positions', 'group_id_sort_order', false);
        $this->forge->dropColumn('organization_positions', 'group_id');
        $this->forge->addKey(['group_name', 'sort_order'], false, false, 'group_name_sort_order');
        $this->forge->processIndexes('organization_positions');

        $this->forge->dropTable('organization_groups', true);
    }
}
