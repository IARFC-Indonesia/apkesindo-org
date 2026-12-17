<?php

namespace App\Controllers;

use App\Libraries\Uuid;
use App\Models\BlogCategoryModel;
use App\Models\BlogModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class BlogController extends BaseController
{
    private const PER_PAGE = 9;

    public function index(): string
    {
        return $this->listing(null);
    }

    public function category(string $slug): string
    {
        $category = (new BlogCategoryModel())->where('slug', $slug)->first();

        if ($category === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $this->listing($category);
    }

    public function show(string $slug): string
    {
        $blogs = new BlogModel();
        $blog  = $blogs->withRelations()->published()->where('blogs.slug', $slug)->first();

        if ($blog === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('blog/show', [
            'title'       => $blog->title,
            'description' => $blog->excerpt,
            'image'       => $blog->thumbnail ? base_url($blog->thumbnail) : null,
            'ogType'      => 'article',
            'blog'        => $blog,
            'others'      => $blogs->withRelations()->published()->where('blogs.id !=', Uuid::toSql($blog->id))->findAll(3),
        ]);
    }

    private function listing(?object $category): string
    {
        $blogs = (new BlogModel())->withRelations()->published();

        if ($category !== null) {
            $blogs->where('blogs.category_id', Uuid::toSql($category->id));
        }

        return view('blog/index', [
            'title'      => $category === null ? setting('blog_title') : $category->name,
            'category'   => $category,
            'categories' => (new BlogCategoryModel())->withBlogCount(true)->findAll(),
            'blogs'      => $blogs->paginate(self::PER_PAGE),
            'pager'      => $blogs->pager,
        ]);
    }
}
