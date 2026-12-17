<?php
/**
 * @var object|null  $position
 * @var list<object> $groups
 */
$value = static fn (string $field): string => (string) old($field, $position->{$field} ?? '', false);
?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<?= form_open($position === null ? 'admin/organization' : "admin/organization/{$position->id}", ['class' => 'panel']) ?>
    <div class="panel-body">
        <div class="mb-3">
            <label class="form-label" for="group_id">Kelompok</label>
            <select class="form-select<?= invalid_class('group_id') ?>" id="group_id" name="group_id" required>
            <?php foreach ($groups as $group): ?>
                <option value="<?= $group->id ?>"<?= $value('group_id') === $group->id ? ' selected' : '' ?>><?= esc($group->name) ?></option>
            <?php endforeach ?>
            </select>
            <?= field_error('group_id') ?>
        </div>
        <div class="mb-3">
            <label class="form-label" for="name">Nama jabatan</label>
            <input class="form-control<?= invalid_class('name') ?>" type="text" id="name" name="name" value="<?= esc($value('name'), 'attr') ?>" maxlength="100" required>
            <?= field_error('name') ?>
            <div class="form-text">Untuk kelompok Ketua Bidang, cukup tulis nama bidangnya.</div>
        </div>
        <div>
            <label class="form-label" for="members">Nama pengurus</label>
            <textarea class="form-control<?= invalid_class('members') ?>" id="members" name="members" rows="5" maxlength="5000" required><?= esc($value('members')) ?></textarea>
            <?= field_error('members') ?>
            <div class="form-text">Satu nama per baris, lengkap dengan gelar. Beri tanda * di akhir nama yang masih dalam proses pengajuan.</div>
        </div>
    </div>
    <div class="panel-footer d-flex gap-2">
        <button class="btn btn-primary" type="submit">Simpan</button>
        <a class="btn btn-light border" href="<?= site_url('admin/organization') ?>">Batal</a>
    </div>
<?= form_close() ?>
<?= $this->endSection() ?>
