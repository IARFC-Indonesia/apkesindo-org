<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BlogCategoryModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

class BlogCategoryController extends BaseController
{
    public function index(): string
    {
        return view('admin/blog_categories/index', [
            'title'      => 'Kategori Blog',
            'categories' => (new BlogCategoryModel())->withBlogCount()->findAll(),
        ]);
    }

    public function store(): RedirectResponse
    {
        return $this->save(null);
    }

    public function update(string $id): RedirectResponse
    {
        return $this->save($this->findOrFail($id));
    }

    public function delete(string $id): RedirectResponse
    {
        $category = $this->findOrFail($id);
        (new BlogCategoryModel())->delete($category->id);

        return redirect()->to('admin/blog-categories')->with('success', "Kategori \"{$category->name}\" dihapus.");
    }

    private function findOrFail(string $id): object
    {
        return (new BlogCategoryModel())->find($id) ?? throw PageNotFoundException::forPageNotFound();
    }

    private function save(?object $category): RedirectResponse
    {
        if (! $this->validate(['name' => ['label' => 'Nama kategori', 'rules' => 'required|max_length[100]']])) {
            return redirect()->to('admin/blog-categories')->with('error', $this->validator->getError('name'));
        }

        $model = new BlogCategoryModel();
        $name  = trim($this->validator->getValidated()['name']);
        $data  = ['name' => $name, 'slug' => $model->uniqueSlug($name, $category?->id)];

        if ($category === null) {
            $model->insert($data);
        } else {
            $model->update($category->id, $data);
        }

        return redirect()->to('admin/blog-categories')->with('success', "Kategori \"{$name}\" tersimpan.");
    }
}
