<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Harus dijalankan setelah accounts dan blog_categories karena foreign key.
 */
class CreateBlogsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'           => ['type' => 'BINARY', 'constraint' => 16],
            'category_id'  => ['type' => 'BINARY', 'constraint' => 16, 'null' => true],
            'account_id'   => ['type' => 'BINARY', 'constraint' => 16, 'comment' => 'Penulis'],
            'title'        => ['type' => 'VARCHAR', 'constraint' => 180],
            'slug'         => ['type' => 'VARCHAR', 'constraint' => 180],
            'excerpt'      => ['type' => 'VARCHAR', 'constraint' => 300, 'null' => true],
            'content'      => ['type' => 'MEDIUMTEXT'],
            'thumbnail'    => ['type' => 'VARCHAR', 'constraint' => 191, 'null' => true],
            'status'       => ['type' => 'ENUM', 'constraint' => ['draft', 'published'], 'default' => 'draft'],
            'published_at' => ['type' => 'DATETIME', 'null' => true],
            'created_at'   => ['type' => 'DATETIME'],
            'updated_at'   => ['type' => 'DATETIME'],
            'deleted_at'   => ['type' => 'DATETIME', 'null' => true],
            // Slug hanya wajib unik di antara postingan yang belum dihapus (soft delete).
            '`active_slug` VARCHAR(180) GENERATED ALWAYS AS (IF(`deleted_at` IS NULL, `slug`, NULL)) VIRTUAL',
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey(['status', 'published_at']);
        $this->forge->addUniqueKey('active_slug', 'blogs_active_slug_unique');
        $this->forge->addForeignKey('category_id', 'blog_categories', 'id', 'CASCADE', 'SET NULL');
        $this->forge->addForeignKey('account_id', 'accounts', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('blogs', false, [
            'ENGINE'          => 'InnoDB',
            'DEFAULT CHARSET' => 'utf8mb4',
            'COLLATE'         => 'utf8mb4_unicode_ci',
        ]);
    }

    public function down()
    {
        $this->forge->dropTable('blogs', true);
    }
}
