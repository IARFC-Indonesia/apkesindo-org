<?php
/** @var string $title */
$user = service('auth')->user();
$path = service('uri')->getPath();
$menu = [
    '' => [
        'admin' => ['bi-grid-1x2', 'Dashboard'],
    ],
    'Blog' => [
        'admin/blogs'           => ['bi-journal-text', 'Postingan'],
        'admin/blog-categories' => ['bi-tags', 'Kategori'],
    ],
    'Website' => [
        'admin/organization' => ['bi-diagram-3', 'Struktur Organisasi'],
        'admin/settings'     => ['bi-sliders', 'Pengaturan'],
        'admin/accounts'     => ['bi-people', 'Akun'],
    ],
];
$isActive = static fn (string $url): bool => trim($path, '/') === $url || ($url !== 'admin' && str_starts_with(trim($path, '/') . '/', $url . '/'));
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title><?= esc($title) ?> - Admin <?= esc(setting('site_name')) ?></title>
    <link rel="icon" href="<?= setting_image('favicon') ?>">
    <?php // Dijalankan sebelum halaman digambar agar sidebar tidak berkedip. ?>
    <script>if (localStorage.getItem('admin-sidebar') === 'collapsed') document.documentElement.classList.add('sidebar-collapsed');</script>
    <link rel="stylesheet" href="<?= vendor_asset('bootstrap-icons/bootstrap-icons.min.css') ?>">
    <?= $this->renderSection('head') ?>
    <link rel="stylesheet" href="<?= webpack_asset('admin.css') ?>">
</head>
<body>
    <aside class="admin-sidebar" id="sidebar">
        <a class="sidebar-brand" href="<?= site_url('admin') ?>">
            <img src="<?= setting_image('favicon') ?>" alt="">
            <span><?= esc(setting('site_name')) ?></span>
        </a>
        <nav aria-label="Menu admin">
        <?php foreach ($menu as $group => $links): ?>
            <?php if ($group !== ''): ?>
            <div class="sidebar-group"><?= $group ?></div>
            <?php endif ?>
            <?php foreach ($links as $url => [$icon, $label]): ?>
            <a class="sidebar-link<?= $isActive($url) ? ' active' : '' ?>" href="<?= site_url($url) ?>" title="<?= $label ?>"<?= $isActive($url) ? ' aria-current="page"' : '' ?>>
                <i class="bi <?= $icon ?>" aria-hidden="true"></i><span><?= $label ?></span>
            </a>
            <?php endforeach ?>
        <?php endforeach ?>
            <div class="sidebar-group">Tautan</div>
            <a class="sidebar-link" href="<?= site_url() ?>" target="_blank" rel="noopener" title="Lihat Website">
                <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i><span>Lihat Website</span>
            </a>
        </nav>
    </aside>
    <button class="sidebar-backdrop" type="button" data-sidebar-close aria-label="Tutup menu"></button>

    <div class="admin-main">
        <header class="admin-header">
            <button class="btn btn-light" type="button" data-sidebar-toggle aria-controls="sidebar" aria-expanded="true" aria-label="Buka atau tutup menu">
                <i class="bi bi-list fs-5" aria-hidden="true"></i>
            </button>
            <h1 class="header-title"><?= esc($title) ?></h1>
            <div class="dropdown">
                <button class="profile-button" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Menu profil">
                    <img src="<?= account_photo($user->photo) ?>" alt="">
                    <span><?= esc(short_name($user->full_name)) ?></span>
                    <i class="bi bi-chevron-down small" aria-hidden="true"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-end">
                    <div class="px-3 py-2">
                        <div class="fw-medium text-truncate"><?= esc($user->full_name) ?></div>
                        <div class="small text-body-secondary text-truncate"><?= esc($user->email) ?></div>
                    </div>
                    <hr class="dropdown-divider">
                    <a class="dropdown-item" href="<?= site_url('admin/profile') ?>"><i class="bi bi-person me-2" aria-hidden="true"></i>Edit Profil</a>
                    <?= form_open('logout') ?>
                        <button class="dropdown-item" type="submit"><i class="bi bi-box-arrow-right me-2" aria-hidden="true"></i>Logout</button>
                    <?= form_close() ?>
                </div>
            </div>
        </header>
        <main class="admin-content">
        <?php if (session('success')): ?>
            <div class="alert alert-success" role="status"><?= esc(session('success')) ?></div>
        <?php endif ?>
        <?php if (session('error')): ?>
            <div class="alert alert-danger" role="alert"><?= esc(session('error')) ?></div>
        <?php endif ?>
            <?= $this->renderSection('content') ?>
        </main>
    </div>

    <div class="modal fade" id="confirm-modal" tabindex="-1" aria-labelledby="confirm-title" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="confirm-title">Hapus data</h2>
                    <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body" data-confirm-message></div>
                <div class="modal-footer">
                    <button class="btn btn-light" type="button" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-danger" type="button" data-confirm-accept>Hapus</button>
                </div>
            </div>
        </div>
    </div>

    <?= $this->renderSection('scripts') ?>
    <script src="<?= webpack_asset('admin.js') ?>" defer></script>
</body>
</html>
