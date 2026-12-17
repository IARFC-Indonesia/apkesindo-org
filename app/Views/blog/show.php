<?= $this->extend('layouts/app') ?>

<?= $this->section('head') ?>
<link rel="stylesheet" href="<?= vendor_asset('ckeditor5/ckeditor5-content.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php if (! empty($isPreview)): ?>
<div class="alert alert-warning rounded-0 border-0 text-center mb-0">
    Pratinjau. <a href="<?= site_url("admin/blogs/{$blog->id}/edit") ?>">Kembali mengedit</a>
</div>
<?php endif ?>
<section class="section">
    <div class="container">
        <article class="article">
            <div class="blog-meta">
                <a href="<?= site_url('blog') ?>"><?= esc(setting('blog_title')) ?></a>
            <?php if ($blog->category_name): ?>
                <a href="<?= site_url('blog/kategori/' . $blog->category_slug) ?>"><?= esc($blog->category_name) ?></a>
            <?php endif ?>
            </div>
            <h1><?= esc($blog->title) ?></h1>
            <div class="blog-meta">
            <?php if ($blog->published_at): ?>
                <time datetime="<?= substr($blog->published_at, 0, 10) ?>"><?= format_date($blog->published_at) ?></time>
            <?php endif ?>
                <span>Oleh <?= esc($blog->author_name) ?></span>
            </div>
        <?php if ($blog->thumbnail): ?>
            <img class="article-image" src="<?= base_url($blog->thumbnail) ?>" alt="">
        <?php endif ?>
            <?php // Isi sudah dibersihkan HtmlCleaner saat disimpan. ?>
            <div class="article-content ck-content mt-4"><?= $blog->content ?></div>
        </article>
    </div>
</section>

<?php if ($others !== []): ?>
<section class="section section-muted">
    <div class="container">
        <h2 class="mb-4">Postingan lainnya</h2>
        <div class="row g-4">
        <?php foreach ($others as $other): ?>
            <div class="col-md-6 col-lg-4"><?= view('partials/blog_card', ['blog' => $other, 'heading' => 'h3']) ?></div>
        <?php endforeach ?>
        </div>
    </div>
</section>
<?php endif ?>
<?= $this->endSection() ?>
