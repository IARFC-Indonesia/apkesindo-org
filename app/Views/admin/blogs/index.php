<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<section class="panel">
    <div class="panel-header">
        <form class="d-flex flex-wrap gap-2" method="get" action="<?= site_url('admin/blogs') ?>" role="search">
            <input class="form-control w-auto" type="search" name="q" value="<?= esc($filter['q'], 'attr') ?>" placeholder="Cari judul" aria-label="Cari judul">
            <select class="form-select w-auto" name="category" aria-label="Kategori">
                <option value="">Semua kategori</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?= $category->id ?>"<?= $filter['category'] === $category->id ? ' selected' : '' ?>><?= esc($category->name) ?></option>
            <?php endforeach ?>
            </select>
            <select class="form-select w-auto" name="status" aria-label="Status">
                <option value="">Semua status</option>
                <option value="published"<?= $filter['status'] === 'published' ? ' selected' : '' ?>>Terbit</option>
                <option value="draft"<?= $filter['status'] === 'draft' ? ' selected' : '' ?>>Draf</option>
            </select>
            <button class="btn btn-light border" type="submit">Terapkan</button>
        </form>
        <a class="btn btn-primary" href="<?= site_url('admin/blogs/create') ?>"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Tulis Postingan</a>
    </div>
<?php if ($blogs === []): ?>
    <div class="empty-state"><?= array_filter($filter) === [] ? 'Belum ada postingan.' : 'Tidak ada postingan yang cocok dengan pencarian ini.' ?></div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>Judul</th><th>Kategori</th><th>Penulis</th><th>Status</th><th>Tanggal terbit</th><th><span class="visually-hidden">Aksi</span></th></tr></thead>
            <tbody>
            <?php foreach ($blogs as $blog): ?>
                <tr>
                    <td class="cell-title"><a href="<?= site_url("admin/blogs/{$blog->id}/edit") ?>"><?= esc($blog->title) ?></a></td>
                    <td><?= esc($blog->category_name ?? '-') ?></td>
                    <td><?= esc($blog->author_name) ?></td>
                    <td><?= view('partials/blog_status', ['blog' => $blog]) ?></td>
                    <td class="text-nowrap"><?= format_date($blog->published_at, true) ?></td>
                    <td>
                        <div class="row-actions">
                            <a class="btn btn-light btn-sm" href="<?= site_url("admin/blogs/{$blog->id}/preview") ?>" target="_blank" aria-label="Pratinjau" title="Pratinjau"><i class="bi bi-eye" aria-hidden="true"></i></a>
                            <a class="btn btn-light btn-sm" href="<?= site_url("admin/blogs/{$blog->id}/edit") ?>" aria-label="Edit" title="Edit"><i class="bi bi-pencil" aria-hidden="true"></i></a>
                            <?= form_open("admin/blogs/{$blog->id}/delete", ['data-confirm' => "Hapus postingan \"{$blog->title}\"?"]) ?>
                                <button class="btn btn-light btn-sm text-danger" type="submit" aria-label="Hapus" title="Hapus"><i class="bi bi-trash" aria-hidden="true"></i></button>
                            <?= form_close() ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table>
    </div>
    <?php if ($pager->getPageCount() > 1): ?>
    <div class="panel-footer"><?= $pager->links('default', 'bootstrap') ?></div>
    <?php endif ?>
<?php endif ?>
</section>
<?= $this->endSection() ?>
