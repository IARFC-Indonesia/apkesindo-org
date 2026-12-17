<?php

namespace App\Models;

class BlogCategoryModel extends UuidModel
{
    protected $table         = 'blog_categories';
    protected $allowedFields = ['name', 'slug'];

    /**
     * Kategori beserta jumlah postingan yang belum dihapus.
     */
    public function withBlogCount(bool $publishedOnly = false): static
    {
        $on = 'blogs.category_id = blog_categories.id AND blogs.deleted_at IS NULL';

        if ($publishedOnly) {
            $on .= " AND blogs.status = 'published' AND blogs.published_at <= " . $this->db->escape(date('Y-m-d H:i:s'));
        }

        return $this->select('blog_categories.*, COUNT(blogs.id) AS blog_count')
            ->join('blogs', $on, $publishedOnly ? 'inner' : 'left', false)
            ->groupBy('blog_categories.id')
            ->orderBy('blog_categories.name');
    }
}
