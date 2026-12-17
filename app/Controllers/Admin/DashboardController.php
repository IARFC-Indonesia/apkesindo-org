<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AccountModel;
use App\Models\BlogCategoryModel;
use App\Models\BlogModel;

class DashboardController extends BaseController
{
    public function index(): string
    {
        $blogs = new BlogModel();

        return view('admin/dashboard', [
            'title'          => 'Dashboard',
            'publishedCount' => $blogs->where('status', BlogModel::PUBLISHED)->countAllResults(),
            'draftCount'     => $blogs->where('status', BlogModel::DRAFT)->countAllResults(),
            'categoryCount'  => (new BlogCategoryModel())->countAllResults(),
            'accountCount'   => (new AccountModel())->countAllResults(),
            'latest'         => $blogs->withRelations()->orderBy('blogs.updated_at', 'DESC')->findAll(5),
        ]);
    }
}
