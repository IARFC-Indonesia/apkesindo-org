<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<?= form_open_multipart('admin/profile', ['class' => 'panel']) ?>
    <div class="panel-body"><?= view('admin/accounts/fields', ['account' => $account, 'isProfile' => true]) ?></div>
    <div class="panel-footer"><button class="btn btn-primary" type="submit">Simpan</button></div>
<?= form_close() ?>
<?= $this->endSection() ?>
