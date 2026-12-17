<?php
/** @var object|null $blog */
$value       = static fn (string $field): string => (string) old($field, $blog->{$field} ?? '', false);
$status      = $value('status') ?: 'draft';
$publishedAt = $value('published_at');
$publishedAt = $publishedAt === '' ? '' : date('Y-m-d\TH:i', strtotime($publishedAt));
?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('head') ?>
<link rel="stylesheet" href="<?= vendor_asset('ckeditor5/ckeditor5.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?= form_open_multipart($blog === null ? 'admin/blogs' : "admin/blogs/{$blog->id}") ?>
<div class="row g-4">
    <div class="col-xl-8">
        <div class="panel">
            <div class="panel-body">
                <div class="mb-3">
                    <label class="form-label" for="title">Judul</label>
                    <input class="form-control form-control-lg<?= invalid_class('title') ?>" type="text" id="title" name="title" value="<?= esc($value('title'), 'attr') ?>" maxlength="180" required>
                    <?= field_error('title') ?>
                </div>
                <label class="form-label" for="content">Isi</label>
                <textarea class="form-control" id="content" name="content" rows="18" data-editor data-upload-url="<?= site_url('admin/blogs/images') ?>" data-csrf="<?= csrf_hash() ?>"><?= esc($value('content')) ?></textarea>
                <?= field_error('content') ?>
                <div class="form-text">Gambar JPG, PNG, atau WebP maksimal 5 MB. Gambar langsung tersimpan di server saat ditambahkan.</div>
            </div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="panel mb-4">
            <div class="panel-header"><h2>Penerbitan</h2></div>
            <div class="panel-body">
                <div class="mb-3">
                    <label class="form-label" for="status">Status</label>
                    <select class="form-select<?= invalid_class('status') ?>" id="status" name="status">
                        <option value="draft"<?= $status === 'draft' ? ' selected' : '' ?>>Draf</option>
                        <option value="published"<?= $status === 'published' ? ' selected' : '' ?>>Terbit</option>
                    </select>
                    <?= field_error('status') ?>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="published_at">Tanggal terbit (WIB)</label>
                    <input class="form-control<?= invalid_class('published_at') ?>" type="datetime-local" id="published_at" name="published_at" value="<?= esc($publishedAt, 'attr') ?>">
                    <?= field_error('published_at') ?>
                    <div class="form-text">Kosongkan untuk terbit sekarang. Isi tanggal mendatang untuk menjadwalkan.</div>
                </div>
                <button class="btn btn-primary w-100" type="submit">Simpan</button>
            <?php if ($blog !== null): ?>
                <a class="btn btn-light border w-100 mt-2" href="<?= site_url("admin/blogs/{$blog->id}/preview") ?>" target="_blank">Lihat pratinjau</a>
            <?php endif ?>
            </div>
        </div>
        <div class="panel mb-4">
            <div class="panel-header"><h2>Detail</h2></div>
            <div class="panel-body">
                <div class="mb-3">
                    <label class="form-label" for="category_id">Kategori</label>
                    <select class="form-select<?= invalid_class('category_id') ?>" id="category_id" name="category_id">
                        <option value="">Tanpa kategori</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= $category->id ?>"<?= $value('category_id') === $category->id ? ' selected' : '' ?>><?= esc($category->name) ?></option>
                    <?php endforeach ?>
                    </select>
                    <?= field_error('category_id') ?>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="slug">Slug</label>
                    <input class="form-control<?= invalid_class('slug') ?>" type="text" id="slug" name="slug" value="<?= esc($value('slug'), 'attr') ?>" maxlength="170">
                    <?= field_error('slug') ?>
                    <div class="form-text">Bagian akhir alamat postingan. Kosongkan untuk dibuat dari judul.</div>
                </div>
                <div>
                    <label class="form-label" for="excerpt">Ringkasan</label>
                    <textarea class="form-control<?= invalid_class('excerpt') ?>" id="excerpt" name="excerpt" rows="4" maxlength="300"><?= esc($value('excerpt')) ?></textarea>
                    <?= field_error('excerpt') ?>
                    <div class="form-text">Kosongkan untuk diambil dari awal isi postingan.</div>
                </div>
            </div>
        </div>
        <div class="panel">
            <div class="panel-header"><h2><label for="thumbnail">Thumbnail</label></h2></div>
            <div class="panel-body">
                <?= view('partials/image_input', [
                    'name'       => 'thumbnail',
                    'src'        => ($blog->thumbnail ?? null) ? base_url($blog->thumbnail) : '',
                    'isPhoto'    => false,
                    'resetName'  => ($blog->thumbnail ?? null) ? 'remove_thumbnail' : null,
                    'resetLabel' => 'Hapus thumbnail',
                    'fallback'   => '',
                ]) ?>
            </div>
        </div>
    </div>
</div>
<?= form_close() ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= vendor_asset('ckeditor5/ckeditor5.umd.js') ?>" defer></script>
<script src="<?= vendor_asset('ckeditor5/translations/id.umd.js') ?>" defer></script>
<?= $this->endSection() ?>
