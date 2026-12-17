<?php

/** @var CodeIgniter\Pager\PagerRenderer $pager */
$pager->setSurroundCount(2);

if ($pager->getPageCount() < 2) {
    return;
}
?>
<nav aria-label="Halaman">
    <ul class="pagination justify-content-center">
    <?php if ($pager->hasPreviousPage()): ?>
        <li class="page-item"><a class="page-link" href="<?= $pager->getPreviousPage() ?>" rel="prev" aria-label="Halaman sebelumnya"><i class="bi bi-chevron-left" aria-hidden="true"></i></a></li>
    <?php endif ?>
    <?php foreach ($pager->links() as $link): ?>
        <li class="page-item<?= $link['active'] ? ' active' : '' ?>"><a class="page-link" href="<?= $link['uri'] ?>"<?= $link['active'] ? ' aria-current="page"' : '' ?>><?= $link['title'] ?></a></li>
    <?php endforeach ?>
    <?php if ($pager->hasNextPage()): ?>
        <li class="page-item"><a class="page-link" href="<?= $pager->getNextPage() ?>" rel="next" aria-label="Halaman berikutnya"><i class="bi bi-chevron-right" aria-hidden="true"></i></a></li>
    <?php endif ?>
    </ul>
</nav>
