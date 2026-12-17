<?php
/**
 * Layout website publik.
 *
 * @var string|null $title       Judul halaman; null untuk beranda.
 * @var string|null $description
 * @var string|null $image       URL absolut gambar saat dibagikan.
 * @var string|null $ogType
 * @var bool|null   $isPreview
 */
$siteName    = setting('site_name');
$pageTitle   = ($title ?? null) === null ? $siteName . ' - ' . setting('site_full_name') : $title . ' - ' . $siteName;
$description = ($description ?? null) ?: setting('site_description');
$image       = ($image ?? null) ?: setting_image('share_image');
$noIndex     = ! empty($isPreview) || service('response')->getStatusCode() === 404;
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($pageTitle) ?></title>
    <meta name="description" content="<?= esc($description, 'attr') ?>">
<?php if ($noIndex): ?>
    <meta name="robots" content="noindex">
<?php else: ?>
    <link rel="canonical" href="<?= esc(current_url(), 'attr') ?>">
<?php endif ?>
    <meta property="og:site_name" content="<?= esc($siteName, 'attr') ?>">
    <meta property="og:type" content="<?= esc($ogType ?? 'website', 'attr') ?>">
    <meta property="og:title" content="<?= esc($pageTitle, 'attr') ?>">
    <meta property="og:description" content="<?= esc($description, 'attr') ?>">
    <meta property="og:url" content="<?= esc(current_url(), 'attr') ?>">
    <meta property="og:image" content="<?= esc($image, 'attr') ?>">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="icon" href="<?= setting_image('favicon') ?>">
    <link rel="stylesheet" href="<?= vendor_asset('bootstrap-icons/bootstrap-icons.min.css') ?>">
    <link rel="stylesheet" href="<?= webpack_asset('app.css') ?>">
    <?= $this->renderSection('head') ?>
</head>
<body>
    <a class="skip-link" href="#konten">Langsung ke konten</a>
    <?= $this->include('partials/header') ?>
    <main id="konten">
        <?= $this->renderSection('content') ?>
    </main>
    <?= $this->include('partials/footer') ?>
    <script src="<?= webpack_asset('app.js') ?>" defer></script>
</body>
</html>
