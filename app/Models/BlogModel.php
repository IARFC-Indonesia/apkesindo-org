<?php

namespace App\Models;

class BlogModel extends UuidModel
{
    public const DRAFT     = 'draft';
    public const PUBLISHED = 'published';

    protected $table          = 'blogs';
    protected $useSoftDeletes = true;
    protected $allowedFields  = ['category_id', 'account_id', 'title', 'slug', 'excerpt', 'content', 'thumbnail', 'status', 'published_at'];
    protected array $casts    = ['id' => 'uuid', 'category_id' => '?uuid', 'account_id' => 'uuid'];

    public function withRelations(): static
    {
        return $this->select('blogs.*, blog_categories.name AS category_name, blog_categories.slug AS category_slug, accounts.full_name AS author_name')
            ->join('blog_categories', 'blog_categories.id = blogs.category_id', 'left')
            ->join('accounts', 'accounts.id = blogs.account_id', 'left');
    }

    /**
     * Hanya postingan yang sudah terbit, terbaru lebih dulu.
     */
    public function published(): static
    {
        return $this->where('blogs.status', self::PUBLISHED)
            ->where('blogs.published_at <=', date('Y-m-d H:i:s'))
            ->orderBy('blogs.published_at', 'DESC');
    }
}
