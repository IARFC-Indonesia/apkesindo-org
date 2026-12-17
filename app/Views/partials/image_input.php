<?php
/**
 * Input gambar dengan pratinjau.
 *
 * @var string      $name
 * @var string      $src        URL gambar saat ini; kosong bila tidak ada.
 * @var bool        $isPhoto    Pratinjau bulat untuk foto profil.
 * @var string|null $resetName  Nama checkbox untuk menghapus/mengembalikan; null bila tidak perlu.
 * @var string      $resetLabel
 * @var string      $fallback   URL gambar setelah dihapus.
 */
?>
<div data-image-input>
    <div class="image-preview<?= $isPhoto ? ' is-photo' : '' ?>">
        <img src="<?= esc($src, 'attr') ?>" alt="Pratinjau"<?= $src === '' ? ' hidden' : '' ?>>
    </div>
    <input class="form-control<?= invalid_class($name) ?>" type="file" id="<?= $name ?>" name="<?= $name ?>" accept="image/jpeg,image/png,image/webp">
    <?= field_error($name) ?>
<?php if ($resetName !== null): ?>
    <div class="form-check mt-2">
        <input class="form-check-input" type="checkbox" id="<?= $resetName ?>" name="<?= $resetName ?>" value="1" data-fallback="<?= esc($fallback, 'attr') ?>">
        <label class="form-check-label" for="<?= $resetName ?>"><?= $resetLabel ?></label>
    </div>
<?php endif ?>
</div>
