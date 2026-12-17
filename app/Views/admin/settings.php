<?php
use App\Libraries\SiteSettings;

/** @var array<string, list<object>> $groups */
$inputTypes = ['email' => 'email', 'url' => 'url', 'phone' => 'tel'];
?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<?php if ($groups === []): ?>
<div class="panel empty-state">Daftar pengaturan masih kosong. Jalankan <code>php spark db:seed SettingSeeder</code> di server.</div>
<?php else: ?>
<?= form_open_multipart('admin/settings') ?>
<?php foreach ($groups as $group => $settings): ?>
    <section class="panel mb-4">
        <div class="panel-header"><h2><?= esc($group) ?></h2></div>
        <div class="panel-body">
            <div class="row g-4">
            <?php foreach ($settings as $setting): ?>
                <?php $value = (string) old($setting->name, $setting->value ?? '', false) ?>
                <div class="<?= $setting->type === 'textarea' ? 'col-12' : 'col-md-6' ?>">
                    <label class="form-label" for="<?= $setting->name ?>"><?= esc($setting->label) ?></label>
                <?php if ($setting->type === 'image'): ?>
                    <?= view('partials/image_input', [
                        'name'       => $setting->name,
                        'src'        => setting_image($setting->name),
                        'isPhoto'    => false,
                        'resetName'  => $setting->value ? 'reset_' . $setting->name : null,
                        'resetLabel' => 'Kembalikan ke gambar bawaan',
                        'fallback'   => webpack_asset(SiteSettings::DEFAULT_IMAGES[$setting->name]),
                    ]) ?>
                <?php elseif ($setting->type === 'textarea'): ?>
                    <textarea class="form-control<?= invalid_class($setting->name) ?>" id="<?= $setting->name ?>" name="<?= $setting->name ?>" rows="3" maxlength="2000"><?= esc($value) ?></textarea>
                    <?= field_error($setting->name) ?>
                <?php else: ?>
                    <input class="form-control<?= invalid_class($setting->name) ?>" type="<?= $inputTypes[$setting->type] ?? 'text' ?>" id="<?= $setting->name ?>" name="<?= $setting->name ?>" value="<?= esc($value, 'attr') ?>">
                    <?= field_error($setting->name) ?>
                <?php endif ?>
                <?php if ($setting->hint): ?>
                    <div class="form-text"><?= esc($setting->hint) ?></div>
                <?php endif ?>
                </div>
            <?php endforeach ?>
            </div>
        </div>
    </section>
<?php endforeach ?>
    <div class="save-bar"><button class="btn btn-primary" type="submit">Simpan Pengaturan</button></div>
<?= form_close() ?>
<?php endif ?>
<?= $this->endSection() ?>
