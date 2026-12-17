<?php

namespace App\Controllers;

use App\Models\BlogModel;
use CodeIgniter\HTTP\ResponseInterface;

class SitemapController extends BaseController
{
    public function index(): ResponseInterface
    {
        $urls = array_map(static fn (string $path) => ['loc' => site_url($path)], ['/', 'tentang-kami', 'keanggotaan', 'struktur-organisasi', 'blog']);

        foreach ((new BlogModel())->select('id, account_id, category_id, slug, updated_at')->published()->findAll() as $blog) {
            $urls[] = ['loc' => site_url('blog/' . $blog->slug), 'lastmod' => substr($blog->updated_at, 0, 10)];
        }

        return $this->response->setContentType('application/xml')->setBody(view('sitemap', ['urls' => $urls], ['debug' => false]));
    }
}
