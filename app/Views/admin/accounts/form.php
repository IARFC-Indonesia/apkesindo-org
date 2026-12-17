<?php $role = old('role', $account->role ?? 'user', false) ?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<?= form_open_multipart($account === null ? 'admin/accounts' : "admin/accounts/{$account->id}", ['class' => 'panel']) ?>
    <div class="panel-body">
        <?= view('admin/accounts/fields', ['account' => $account, 'isProfile' => false]) ?>
        <div>
            <label class="form-label" for="role">Peran</label>
            <select class="form-select<?= invalid_class('role') ?>" id="role" name="role">
                <option value="user"<?= $role === 'user' ? ' selected' : '' ?>>User</option>
                <option value="admin"<?= $role === 'admin' ? ' selected' : '' ?>>Admin</option>
            </select>
            <?= field_error('role') ?>
            <div class="form-text">Hanya Admin yang bisa masuk ke halaman admin.</div>
        </div>
    </div>
    <div class="panel-footer d-flex gap-2">
        <button class="btn btn-primary" type="submit">Simpan</button>
        <a class="btn btn-light border" href="<?= site_url('admin/accounts') ?>">Batal</a>
    </div>
<?= form_close() ?>
<?= $this->endSection() ?>
