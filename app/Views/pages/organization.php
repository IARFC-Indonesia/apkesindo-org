<?php
/** @var list<object> $groups */
$groups     = array_filter($groups, static fn (object $group): bool => $group->positions !== []);
$members    = array_merge(...array_column(array_merge(...array_column($groups, 'positions')), 'members'));
$hasPending = array_any($members, static fn (string $name): bool => str_ends_with($name, '*'));
?>
<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<header class="page-title"><div class="container"><h1>Struktur Organisasi</h1></div></header>

<section class="section section-muted">
    <div class="container">
    <?php if ($groups === []): ?>
        <p class="mb-0">Susunan pengurus belum tersedia.</p>
    <?php endif ?>
    <?php foreach ($groups as $group): ?>
        <div class="org-group">
            <h2 class="org-heading"><?= esc($group->name) ?></h2>
            <div class="row g-3 g-lg-4">
            <?php foreach ($group->positions as $position): ?>
                <div class="<?= (int) $group->cards_per_row === 2 ? 'col-md-6' : 'col-md-6 col-lg-4' ?>">
                    <div class="org-card">
                        <h3><?= esc($position->name) ?></h3>
                        <ul>
                        <?php foreach ($position->members as $name): ?>
                            <li><?= esc($name) ?></li>
                        <?php endforeach ?>
                        </ul>
                    </div>
                </div>
            <?php endforeach ?>
            </div>
        </div>
    <?php endforeach ?>
    <?php if ($hasPending): ?>
        <p class="small mt-4 mb-0">*) masih dalam proses pengajuan</p>
    <?php endif ?>
    </div>
</section>
<?= $this->endSection() ?>
