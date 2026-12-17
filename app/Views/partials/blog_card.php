<?php
/**
 * @var object $blog
 * @var string $heading Tag judul: h2 atau h3.
 */
?>
<article class="blog-card">
    <img class="blog-card-image<?= $blog->thumbnail ? '' : ' is-placeholder' ?>" src="<?= $blog->thumbnail ? base_url($blog->thumbnail) : setting_image('logo_header') ?>" alt="" loading="lazy">
    <div class="blog-card-body">
        <div class="blog-meta">
            <time datetime="<?= substr($blog->published_at, 0, 10) ?>"><?= format_date($blog->published_at) ?></time>
        <?php if ($blog->category_name): ?>
            <span><?= esc($blog->category_name) ?></span>
        <?php endif ?>
        </div>
        <<?= $heading ?>><a class="stretched-link" href="<?= site_url('blog/' . $blog->slug) ?>"><?= esc($blog->title) ?></a></<?= $heading ?>>
        <p><?= esc($blog->excerpt) ?></p>
    </div>
</article>
