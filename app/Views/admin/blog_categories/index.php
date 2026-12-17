<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<section class="panel">
    <div class="panel-header">
        <h2>Daftar kategori</h2>
        <button class="btn btn-primary" type="button" data-category-form data-action="<?= site_url('admin/blog-categories') ?>"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Tambah Kategori</button>
    </div>
<?php if ($categories === []): ?>
    <div class="empty-state">Belum ada kategori.</div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>Nama</th><th>Slug</th><th>Postingan</th><th><span class="visually-hidden">Aksi</span></th></tr></thead>
            <tbody>
            <?php foreach ($categories as $category): ?>
                <tr>
                    <td class="fw-medium"><?= esc($category->name) ?></td>
                    <td><?= esc($category->slug) ?></td>
                    <td><a href="<?= site_url('admin/blogs?category=' . $category->id) ?>"><?= $category->blog_count ?></a></td>
                    <td>
                        <div class="row-actions">
                            <button class="btn btn-light btn-sm" type="button" data-category-form data-action="<?= site_url("admin/blog-categories/{$category->id}") ?>" data-name="<?= esc($category->name, 'attr') ?>" aria-label="Edit" title="Edit"><i class="bi bi-pencil" aria-hidden="true"></i></button>
                            <?= form_open("admin/blog-categories/{$category->id}/delete", ['data-confirm' => "Hapus kategori \"{$category->name}\"? Postingan di dalamnya tetap ada dan menjadi tanpa kategori."]) ?>
                                <button class="btn btn-light btn-sm text-danger" type="submit" aria-label="Hapus" title="Hapus"><i class="bi bi-trash" aria-hidden="true"></i></button>
                            <?= form_close() ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table>
    </div>
<?php endif ?>
</section>

<div class="modal fade" id="category-modal" tabindex="-1" aria-labelledby="category-modal-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <?= form_open('admin/blog-categories', ['class' => 'modal-content']) ?>
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="category-modal-title">Tambah Kategori</h2>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <label class="form-label" for="name">Nama kategori</label>
                <input class="form-control" type="text" id="name" name="name" maxlength="100" required>
            </div>
            <div class="modal-footer">
                <button class="btn btn-light" type="button" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-primary" type="submit">Simpan</button>
            </div>
        <?= form_close() ?>
    </div>
</div>
<?= $this->endSection() ?>
