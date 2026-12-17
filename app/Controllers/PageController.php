<?php

namespace App\Controllers;

use App\Models\BlogModel;
use App\Models\OrganizationGroupModel;

class PageController extends BaseController
{
    public function home(): string
    {
        return view('pages/home', [
            'title' => null,
            'blogs' => (new BlogModel())->withRelations()->published()->findAll(3),
        ]);
    }

    public function about(): string
    {
        return view('pages/about', ['title' => 'Tentang APKESINDO']);
    }

    public function membership(): string
    {
        return view('pages/membership', ['title' => 'Jenis dan Syarat Keanggotaan']);
    }

    public function organization(): string
    {
        return view('pages/organization', [
            'title'  => 'Struktur Organisasi',
            'groups' => (new OrganizationGroupModel())->withPositions(),
        ]);
    }

    public function notFound(): string
    {
        $this->response->setStatusCode(404);

        return view('pages/not_found', ['title' => 'Halaman tidak ditemukan']);
    }
}
