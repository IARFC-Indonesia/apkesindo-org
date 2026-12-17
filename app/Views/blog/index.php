<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<header class="page-title">
    <div class="container">
        <h1><?= esc($title) ?></h1>
    <?php if ($category === null && setting('blog_description') !== ''): ?>
        <p><?= nl2br(esc(setting('blog_description'))) ?></p>
    <?php endif ?>
    </div>
</header>

<section class="section section-muted">
    <div class="container">
    <?php if ($categories !== []): ?>
        <nav class="category-nav" aria-label="Kategori blog">
            <a href="<?= site_url('blog') ?>"<?= $category === null ? ' class="active" aria-current="page"' : '' ?>>Semua</a>
        <?php foreach ($categories as $item): ?>
            <a href="<?= site_url('blog/kategori/' . $item->slug) ?>"<?= $category?->id === $item->id ? ' class="active" aria-current="page"' : '' ?>><?= esc($item->name) ?></a>
        <?php endforeach ?>
        </nav>
    <?php endif ?>
    <?php if ($blogs === []): ?>
        <div class="empty-state">Belum ada postingan di sini.</div>
    <?php else: ?>
        <div class="row g-4 mb-5">
        <?php foreach ($blogs as $blog): ?>
            <div class="col-md-6 col-lg-4"><?= view('partials/blog_card', ['blog' => $blog, 'heading' => 'h2']) ?></div>
        <?php endforeach ?>
        </div>
        <?= $pager->links('default', 'bootstrap') ?>
    <?php endif ?>
    </div>
</section>
<?= $this->endSection() ?>
