<?= '<?xml version="1.0" encoding="UTF-8"?>' . "\n" ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ($urls as $url): ?>
    <url><loc><?= esc($url['loc']) ?></loc><?php if (isset($url['lastmod'])): ?><lastmod><?= $url['lastmod'] ?></lastmod><?php endif ?></url>
<?php endforeach ?>
</urlset>
