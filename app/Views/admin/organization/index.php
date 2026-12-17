<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-end gap-2 mb-3">
    <a class="btn btn-light border" href="<?= site_url('struktur-organisasi') ?>" target="_blank"><i class="bi bi-eye me-1" aria-hidden="true"></i>Lihat halaman</a>
    <a class="btn btn-light border" href="<?= site_url('admin/organization/groups/create') ?>"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Tambah Kelompok</a>
<?php if ($groups !== []): ?>
    <a class="btn btn-primary" href="<?= site_url('admin/organization/create') ?>"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Tambah Jabatan</a>
<?php endif ?>
</div>
<?php if ($groups === []): ?>
<div class="panel empty-state">Belum ada kelompok. Tambahkan kelompok dulu, lalu isi jabatannya.</div>
<?php endif ?>
<?php foreach ($groups as $g => $group): ?>
<section class="panel mb-4">
    <div class="panel-header">
        <h2><?= esc($group->name) ?></h2>
        <div class="row-actions">
            <?= view('admin/organization/move_buttons', [
                'action'  => "admin/organization/groups/{$group->id}/move",
                'name'    => "kelompok {$group->name}",
                'isFirst' => $g === 0,
                'isLast'  => $g === count($groups) - 1,
            ]) ?>
            <a class="btn btn-light btn-sm" href="<?= site_url("admin/organization/groups/{$group->id}/edit") ?>" aria-label="Edit kelompok <?= esc($group->name, 'attr') ?>" title="Edit kelompok"><i class="bi bi-pencil" aria-hidden="true"></i></a>
            <?= form_open("admin/organization/groups/{$group->id}/delete", [
                'data-confirm' => "Hapus kelompok \"{$group->name}\"?",
                'title'        => $group->positions === [] ? 'Hapus kelompok' : 'Pindahkan atau hapus jabatannya dulu',
            ]) ?>
                <button class="btn btn-light btn-sm text-danger" type="submit" aria-label="Hapus kelompok <?= esc($group->name, 'attr') ?>"<?= $group->positions === [] ? '' : ' disabled' ?>><i class="bi bi-trash" aria-hidden="true"></i></button>
            <?= form_close() ?>
        </div>
    </div>
<?php if ($group->positions === []): ?>
    <div class="empty-state">Belum ada jabatan. Kelompok ini tidak ditampilkan di website.</div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th class="w-25">Jabatan</th><th>Nama pengurus</th><th><span class="visually-hidden">Aksi</span></th></tr></thead>
            <tbody>
            <?php foreach ($group->positions as $i => $position): ?>
                <tr>
                    <td class="cell-title"><a href="<?= site_url("admin/organization/{$position->id}/edit") ?>"><?= esc($position->name) ?></a></td>
                    <td>
                    <?php foreach ($position->members as $member): ?>
                        <div><?= esc($member) ?></div>
                    <?php endforeach ?>
                    </td>
                    <td>
                        <div class="row-actions">
                            <?= view('admin/organization/move_buttons', [
                                'action'  => "admin/organization/{$position->id}/move",
                                'name'    => $position->name,
                                'isFirst' => $i === 0,
                                'isLast'  => $i === count($group->positions) - 1,
                            ]) ?>
                            <a class="btn btn-light btn-sm" href="<?= site_url("admin/organization/{$position->id}/edit") ?>" aria-label="Edit" title="Edit"><i class="bi bi-pencil" aria-hidden="true"></i></a>
                            <?= form_open("admin/organization/{$position->id}/delete", ['data-confirm' => "Hapus jabatan \"{$position->name}\" beserta nama pengurusnya?"]) ?>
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
<?php endforeach ?>
<?= $this->endSection() ?>
