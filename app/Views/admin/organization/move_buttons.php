<?php
/**
 * Tombol naik/turun untuk kelompok dan jabatan.
 *
 * @var string $action
 * @var string $name
 * @var bool   $isFirst
 * @var bool   $isLast
 */
?>
<?= form_open($action, ['class' => 'd-flex gap-1']) ?>
    <button class="btn btn-light btn-sm" type="submit" name="direction" value="up" aria-label="Naikkan <?= esc($name, 'attr') ?>" title="Naikkan"<?= $isFirst ? ' disabled' : '' ?>><i class="bi bi-arrow-up" aria-hidden="true"></i></button>
    <button class="btn btn-light btn-sm" type="submit" name="direction" value="down" aria-label="Turunkan <?= esc($name, 'attr') ?>" title="Turunkan"<?= $isLast ? ' disabled' : '' ?>><i class="bi bi-arrow-down" aria-hidden="true"></i></button>
<?= form_close() ?>
