<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->addPlaceholder('uuid', '[0-9a-f]{8}-[0-9a-f]{4}-7[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}');
$routes->set404Override('App\Controllers\PageController::notFound');

// Website publik
$routes->get('/', 'PageController::home');
$routes->get('tentang-kami', 'PageController::about');
$routes->get('keanggotaan', 'PageController::membership');
$routes->get('struktur-organisasi', 'PageController::organization');
$routes->get('blog', 'BlogController::index');
$routes->get('blog/kategori/(:segment)', 'BlogController::category/$1');
$routes->get('blog/(:segment)', 'BlogController::show/$1');
$routes->get('sitemap.xml', 'SitemapController::index');

// Alamat lama dari WordPress
$routes->addRedirect('about', 'tentang-kami', 301);
$routes->addRedirect('struktur-organisasi-2', 'struktur-organisasi', 301);

// Login
$routes->get('login', 'AuthController::index');
$routes->post('login', 'AuthController::login');
$routes->post('logout', 'AuthController::logout');

// Admin
$routes->group('admin', ['namespace' => 'App\Controllers\Admin', 'filter' => 'admin'], static function (RouteCollection $routes) {
    $routes->get('/', 'DashboardController::index');

    $routes->get('blogs', 'BlogController::index');
    $routes->get('blogs/create', 'BlogController::create');
    $routes->post('blogs', 'BlogController::store');
    $routes->post('blogs/images', 'BlogController::uploadImage');
    $routes->get('blogs/(:uuid)/edit', 'BlogController::edit/$1');
    $routes->get('blogs/(:uuid)/preview', 'BlogController::preview/$1');
    $routes->post('blogs/(:uuid)', 'BlogController::update/$1');
    $routes->post('blogs/(:uuid)/delete', 'BlogController::delete/$1');

    $routes->get('blog-categories', 'BlogCategoryController::index');
    $routes->post('blog-categories', 'BlogCategoryController::store');
    $routes->post('blog-categories/(:uuid)', 'BlogCategoryController::update/$1');
    $routes->post('blog-categories/(:uuid)/delete', 'BlogCategoryController::delete/$1');

    $routes->get('organization', 'OrganizationController::index');
    $routes->get('organization/create', 'OrganizationController::create');
    $routes->post('organization', 'OrganizationController::store');
    $routes->get('organization/groups/create', 'OrganizationGroupController::create');
    $routes->post('organization/groups', 'OrganizationGroupController::store');
    $routes->get('organization/groups/(:uuid)/edit', 'OrganizationGroupController::edit/$1');
    $routes->post('organization/groups/(:uuid)', 'OrganizationGroupController::update/$1');
    $routes->post('organization/groups/(:uuid)/move', 'OrganizationGroupController::move/$1');
    $routes->post('organization/groups/(:uuid)/delete', 'OrganizationGroupController::delete/$1');
    $routes->get('organization/(:uuid)/edit', 'OrganizationController::edit/$1');
    $routes->post('organization/(:uuid)', 'OrganizationController::update/$1');
    $routes->post('organization/(:uuid)/move', 'OrganizationController::move/$1');
    $routes->post('organization/(:uuid)/delete', 'OrganizationController::delete/$1');

    $routes->get('accounts', 'AccountController::index');
    $routes->get('accounts/create', 'AccountController::create');
    $routes->post('accounts', 'AccountController::store');
    $routes->get('accounts/(:uuid)/edit', 'AccountController::edit/$1');
    $routes->post('accounts/(:uuid)', 'AccountController::update/$1');
    $routes->post('accounts/(:uuid)/delete', 'AccountController::delete/$1');

    $routes->get('settings', 'SettingController::index');
    $routes->post('settings', 'SettingController::update');

    $routes->get('profile', 'ProfileController::edit');
    $routes->post('profile', 'ProfileController::update');
});
