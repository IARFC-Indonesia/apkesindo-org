<?php
/** @var object|null $group */
$value       = static fn (string $field): string => (string) old($field, $group->{$field} ?? '', false);
$cardsPerRow = $value('cards_per_row') ?: '3';
?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<?= form_open($group === null ? 'admin/organization/groups' : "admin/organization/groups/{$group->id}", ['class' => 'panel']) ?>
    <div class="panel-body">
        <div class="mb-3">
            <label class="form-label" for="name">Nama kelompok</label>
            <input class="form-control<?= invalid_class('name') ?>" type="text" id="name" name="name" value="<?= esc($value('name'), 'attr') ?>" maxlength="100" required>
            <?= field_error('name') ?>
            <div class="form-text">Tampil sebagai judul bagian di halaman Struktur Organisasi.</div>
        </div>
        <div>
            <label class="form-label" for="cards_per_row">Kartu per baris</label>
            <select class="form-select<?= invalid_class('cards_per_row') ?>" id="cards_per_row" name="cards_per_row">
                <option value="3"<?= $cardsPerRow === '3' ? ' selected' : '' ?>>3 kartu</option>
                <option value="2"<?= $cardsPerRow === '2' ? ' selected' : '' ?>>2 kartu (lebih lebar)</option>
            </select>
            <?= field_error('cards_per_row') ?>
            <div class="form-text">Berlaku di layar komputer. Di tablet dan ponsel menyesuaikan otomatis.</div>
        </div>
    </div>
    <div class="panel-footer d-flex gap-2">
        <button class="btn btn-primary" type="submit">Simpan</button>
        <a class="btn btn-light border" href="<?= site_url('admin/organization') ?>">Batal</a>
    </div>
<?= form_close() ?>
<?= $this->endSection() ?>
