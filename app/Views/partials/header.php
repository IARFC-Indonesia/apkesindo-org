<?php
$menu = [
    ''                    => 'Sejarah',
    'tentang-kami'        => 'Tentang Kami',
    'keanggotaan'         => 'Keanggotaan dan Persyaratan',
    'struktur-organisasi' => 'Struktur Organisasi',
    'blog'                => 'Blog',
];
$current = service('uri')->getSegment(1);
?>
<header class="site-header">
    <nav class="navbar navbar-expand-lg" aria-label="Menu utama">
        <div class="container">
            <a class="navbar-brand" href="<?= site_url() ?>">
                <img class="site-logo" src="<?= setting_image('logo_header') ?>" alt="<?= esc(setting('site_name'), 'attr') ?>">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Buka menu">
                <i class="bi bi-list fs-2" aria-hidden="true"></i>
            </button>
            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav ms-auto">
                <?php foreach ($menu as $path => $label): ?>
                    <li class="nav-item">
                        <a class="nav-link<?= $current === $path ? ' active' : '' ?>" href="<?= site_url($path) ?>"<?= $current === $path ? ' aria-current="page"' : '' ?>><?= $label ?></a>
                    </li>
                <?php endforeach ?>
                </ul>
            </div>
        </div>
    </nav>
</header>
