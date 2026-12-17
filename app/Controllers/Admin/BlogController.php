<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\ImageStorage;
use App\Libraries\Uuid;
use App\Models\BlogCategoryModel;
use App\Models\BlogModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;
use RuntimeException;

class BlogController extends BaseController
{
    private const THUMBNAIL_WIDTH = 1200;
    private const CONTENT_WIDTH   = 1600;

    public function index(): string
    {
        $blogs    = (new BlogModel())->withRelations()->orderBy('blogs.created_at', 'DESC');
        $search   = trim((string) $this->request->getGet('q'));
        $status   = (string) $this->request->getGet('status');
        $category = (string) $this->request->getGet('category');

        if ($search !== '') {
            $blogs->like('blogs.title', $search);
        }
        if (in_array($status, [BlogModel::DRAFT, BlogModel::PUBLISHED], true)) {
            $blogs->where('blogs.status', $status);
        }
        if (Uuid::isValid($category)) {
            $blogs->where('blogs.category_id', Uuid::toSql($category));
        }

        return view('admin/blogs/index', [
            'title'      => 'Postingan',
            'blogs'      => $blogs->paginate(),
            'pager'      => $blogs->pager,
            'categories' => (new BlogCategoryModel())->orderBy('name')->findAll(),
            'filter'     => ['q' => $search, 'status' => $status, 'category' => $category],
        ]);
    }

    public function create(): string
    {
        return $this->form(null);
    }

    public function store(): RedirectResponse
    {
        return $this->save(null);
    }

    public function edit(string $id): string
    {
        return $this->form($this->findOrFail($id));
    }

    public function update(string $id): RedirectResponse
    {
        return $this->save($this->findOrFail($id));
    }

    public function preview(string $id): string
    {
        $blog = (new BlogModel())->withRelations()->find($id) ?? throw PageNotFoundException::forPageNotFound();

        return view('blog/show', [
            'title'       => $blog->title,
            'description' => $blog->excerpt,
            'blog'        => $blog,
            'others'      => [],
            'isPreview'   => true,
        ]);
    }

    public function delete(string $id): RedirectResponse
    {
        $blog = $this->findOrFail($id);
        (new BlogModel())->delete($blog->id);

        return redirect()->to('admin/blogs')->with('success', "Postingan \"{$blog->title}\" dihapus.");
    }

    /**
     * Unggahan gambar dari CKEditor (SimpleUploadAdapter).
     */
    public function uploadImage(): ResponseInterface
    {
        if (! $this->validate(['upload' => ['label' => 'Gambar', 'rules' => ImageStorage::rules('upload', true)]])) {
            return $this->uploadError($this->validator->getError('upload'));
        }

        try {
            $path = service('imageStorage')->store($this->request->getFile('upload'), 'blogs/' . date('Y'), self::CONTENT_WIDTH);
        } catch (RuntimeException $e) {
            return $this->uploadError($e->getMessage());
        }

        // Tanpa nama domain, supaya isi postingan tetap benar bila domain berganti.
        return $this->response->setStatusCode(201)->setJSON(['url' => parse_url(base_url($path), PHP_URL_PATH)]);
    }

    private function uploadError(string $message): ResponseInterface
    {
        return $this->response->setStatusCode(422)->setJSON(['error' => ['message' => $message]]);
    }

    private function findOrFail(string $id): object
    {
        return (new BlogModel())->find($id) ?? throw PageNotFoundException::forPageNotFound();
    }

    private function form(?object $blog): string
    {
        return view('admin/blogs/form', [
            'title'      => $blog === null ? 'Tulis Postingan' : 'Edit Postingan',
            'blog'       => $blog,
            'categories' => (new BlogCategoryModel())->orderBy('name')->findAll(),
        ]);
    }

    private function save(?object $blog): RedirectResponse
    {
        $rules = [
            'title'        => ['label' => 'Judul', 'rules' => 'required|max_length[180]'],
            'slug'         => ['label' => 'Slug', 'rules' => 'permit_empty|max_length[170]'],
            'excerpt'      => ['label' => 'Ringkasan', 'rules' => 'permit_empty|max_length[300]'],
            'content'      => ['label' => 'Isi', 'rules' => 'required'],
            'category_id'  => ['label' => 'Kategori', 'rules' => 'permit_empty|max_length[36]'],
            'status'       => ['label' => 'Status', 'rules' => 'required|in_list[draft,published]'],
            'published_at' => ['label' => 'Tanggal terbit', 'rules' => 'permit_empty|valid_date[Y-m-d\TH:i]'],
            'thumbnail'    => ['label' => 'Thumbnail', 'rules' => ImageStorage::rules('thumbnail')],
        ];

        if (! $this->validate($rules)) {
            return $this->backWithErrors($this->validator->getErrors());
        }

        $input   = $this->validator->getValidated();
        $content = service('htmlCleaner')->clean($input['content']);

        if ($content === '') {
            return $this->backWithErrors(['content' => 'Isi postingan wajib diisi.']);
        }

        $category = $input['category_id'] ? (new BlogCategoryModel())->find($input['category_id']) : null;

        if ($input['category_id'] && $category === null) {
            return $this->backWithErrors(['category_id' => 'Kategori tidak ditemukan.']);
        }

        $model       = new BlogModel();
        $publishedAt = $input['published_at'] ? date('Y-m-d H:i:s', strtotime($input['published_at'])) : null;

        if ($input['status'] === BlogModel::PUBLISHED) {
            $publishedAt ??= date('Y-m-d H:i:s');
        }

        $data = [
            'title'        => trim($input['title']),
            'slug'         => $model->uniqueSlug($input['slug'] ?: $input['title'], $blog?->id),
            'excerpt'      => trim((string) $input['excerpt']) ?: service('htmlCleaner')->excerpt($content),
            'content'      => $content,
            'category_id'  => $category?->id,
            'status'       => $input['status'],
            'published_at' => $publishedAt,
        ];

        $file = $this->request->getFile('thumbnail');

        if ($file !== null && $file->isValid()) {
            try {
                $data['thumbnail'] = service('imageStorage')->store($file, 'blogs/' . date('Y'), self::THUMBNAIL_WIDTH);
            } catch (RuntimeException $e) {
                return $this->backWithErrors(['thumbnail' => $e->getMessage()]);
            }
        } elseif ($this->request->getPost('remove_thumbnail')) {
            $data['thumbnail'] = null;
        }

        if ($blog === null) {
            $id = $model->insert($data + ['account_id' => service('auth')->user()->id]);
        } else {
            $id = $blog->id;
            $model->update($id, $data);

            if (array_key_exists('thumbnail', $data)) {
                service('imageStorage')->delete($blog->thumbnail);
            }
        }

        return redirect()->to("admin/blogs/{$id}/edit")->with('success', 'Postingan tersimpan.');
    }
}
