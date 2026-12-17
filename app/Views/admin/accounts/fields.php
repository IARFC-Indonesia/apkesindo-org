<?php
/**
 * Kolom form yang dipakai bersama oleh Akun dan Edit Profil.
 *
 * @var object|null $account
 * @var bool        $isProfile
 */
$value    = static fn (string $field): string => (string) old($field, $account->{$field} ?? '', false);
$hasPhoto = ($account->photo ?? null) !== null;
?>
<div class="mb-4">
    <label class="form-label" for="photo">Foto profil</label>
    <?= view('partials/image_input', [
        'name'       => 'photo',
        'src'        => account_photo($account->photo ?? null),
        'isPhoto'    => true,
        'resetName'  => $hasPhoto ? 'remove_photo' : null,
        'resetLabel' => 'Hapus foto',
        'fallback'   => account_photo(null),
    ]) ?>
</div>
<div class="mb-3">
    <label class="form-label" for="full_name">Nama lengkap</label>
    <input class="form-control<?= invalid_class('full_name') ?>" type="text" id="full_name" name="full_name" value="<?= esc($value('full_name'), 'attr') ?>" maxlength="100" autocomplete="name" required>
    <?= field_error('full_name') ?>
</div>
<div class="mb-3">
    <label class="form-label" for="email">Email</label>
    <input class="form-control<?= invalid_class('email') ?>" type="email" id="email" name="email" value="<?= esc($value('email'), 'attr') ?>" maxlength="150" autocomplete="email" required>
    <?= field_error('email') ?>
</div>
<div class="mb-3">
    <label class="form-label" for="phone">Nomor telepon</label>
    <input class="form-control<?= invalid_class('phone') ?>" type="tel" id="phone" name="phone" value="<?= esc($value('phone'), 'attr') ?>" maxlength="25" autocomplete="tel" placeholder="6281234567890">
    <?= field_error('phone') ?>
    <div class="form-text">Disimpan dalam format 62xxx. Nomor yang diawali 0 diubah otomatis.</div>
</div>
<?php if ($isProfile): ?>
<h2 class="fs-6 mt-4 mb-1">Ganti password</h2>
<p class="form-text mb-3">Kosongkan jika tidak ingin mengganti password.</p>
<div class="mb-3">
    <label class="form-label" for="current_password">Password saat ini</label>
    <input class="form-control<?= invalid_class('current_password') ?>" type="password" id="current_password" name="current_password" maxlength="72" autocomplete="current-password">
    <?= field_error('current_password') ?>
</div>
<?php endif ?>
<div class="mb-3">
    <label class="form-label" for="password"><?= $account === null ? 'Password' : 'Password baru' ?></label>
    <div class="input-group">
        <input class="form-control<?= invalid_class('password') ?>" type="password" id="password" name="password" minlength="8" maxlength="72" autocomplete="new-password"<?= $account === null ? ' required' : '' ?>>
        <button class="btn btn-toggle-password" type="button" data-toggle-password="password" aria-label="Lihat password" aria-pressed="false"><i class="bi bi-eye" aria-hidden="true"></i></button>
    </div>
    <?= field_error('password') ?>
    <div class="form-text">Minimal 8 karakter.<?= $account !== null && ! $isProfile ? ' Kosongkan jika tidak ingin mengganti.' : '' ?></div>
</div>
<div class="mb-3">
    <label class="form-label" for="password_confirm">Ulangi password</label>
    <input class="form-control<?= invalid_class('password_confirm') ?>" type="password" id="password_confirm" name="password_confirm" maxlength="72" autocomplete="new-password"<?= $account === null ? ' required' : '' ?>>
    <?= field_error('password_confirm') ?>
</div>
