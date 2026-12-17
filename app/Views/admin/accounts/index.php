<?php $selfId = service('auth')->user()->id ?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<section class="panel">
    <div class="panel-header">
        <form class="d-flex gap-2" method="get" action="<?= site_url('admin/accounts') ?>" role="search">
            <input class="form-control" type="search" name="q" value="<?= esc($search, 'attr') ?>" placeholder="Cari nama, email, telepon" aria-label="Cari akun">
            <button class="btn btn-light border" type="submit">Cari</button>
        </form>
        <a class="btn btn-primary" href="<?= site_url('admin/accounts/create') ?>"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Tambah Akun</a>
    </div>
<?php if ($accounts === []): ?>
    <div class="empty-state">Tidak ada akun yang cocok.</div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>Nama</th><th>Telepon</th><th>Peran</th><th>Dibuat</th><th><span class="visually-hidden">Aksi</span></th></tr></thead>
            <tbody>
            <?php foreach ($accounts as $account): ?>
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            <img class="avatar" src="<?= account_photo($account->photo) ?>" alt="">
                            <div>
                                <div class="fw-medium text-dark"><?= esc($account->full_name) ?><?= $account->id === $selfId ? ' (Anda)' : '' ?></div>
                                <div class="small"><?= esc($account->email) ?></div>
                            </div>
                        </div>
                    </td>
                    <td><?= esc($account->phone ?? '-') ?></td>
                    <td><?= $account->role === 'admin' ? 'Admin' : 'User' ?></td>
                    <td class="text-nowrap"><?= format_date($account->created_at) ?></td>
                    <td>
                        <div class="row-actions">
                            <a class="btn btn-light btn-sm" href="<?= site_url("admin/accounts/{$account->id}/edit") ?>" aria-label="Edit" title="Edit"><i class="bi bi-pencil" aria-hidden="true"></i></a>
                        <?php if ($account->id !== $selfId): ?>
                            <?= form_open("admin/accounts/{$account->id}/delete", ['data-confirm' => "Hapus akun \"{$account->full_name}\"? Postingan yang ditulisnya tetap ada."]) ?>
                                <button class="btn btn-light btn-sm text-danger" type="submit" aria-label="Hapus" title="Hapus"><i class="bi bi-trash" aria-hidden="true"></i></button>
                            <?= form_close() ?>
                        <?php endif ?>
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
