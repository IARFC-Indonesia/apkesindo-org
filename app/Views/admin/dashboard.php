<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="panel stats">
    <a href="<?= site_url('admin/blogs?status=published') ?>"><strong><?= $publishedCount ?></strong>Postingan terbit</a>
    <a href="<?= site_url('admin/blogs?status=draft') ?>"><strong><?= $draftCount ?></strong>Draf</a>
    <a href="<?= site_url('admin/blog-categories') ?>"><strong><?= $categoryCount ?></strong>Kategori</a>
    <a href="<?= site_url('admin/accounts') ?>"><strong><?= $accountCount ?></strong>Akun</a>
</div>

<section class="panel">
    <div class="panel-header">
        <h2>Postingan terakhir diubah</h2>
        <a class="btn btn-primary btn-sm" href="<?= site_url('admin/blogs/create') ?>"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Tulis Postingan</a>
    </div>
<?php if ($latest === []): ?>
    <div class="empty-state">Belum ada postingan. Mulai dengan menulis postingan pertama.</div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>Judul</th><th>Status</th><th>Diubah</th></tr></thead>
            <tbody>
            <?php foreach ($latest as $blog): ?>
                <tr>
                    <td class="cell-title"><a href="<?= site_url("admin/blogs/{$blog->id}/edit") ?>"><?= esc($blog->title) ?></a></td>
                    <td><?= view('partials/blog_status', ['blog' => $blog]) ?></td>
                    <td class="text-nowrap"><?= format_date($blog->updated_at, true) ?></td>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table>
    </div>
<?php endif ?>
</section>
<?= $this->endSection() ?>
