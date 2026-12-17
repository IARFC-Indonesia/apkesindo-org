<?php
/** @var object $blog */
[$class, $label] = match (true) {
    $blog->status === 'draft'                  => ['', 'Draf'],
    $blog->published_at > date('Y-m-d H:i:s')  => [' is-scheduled', 'Terjadwal'],
    default                                    => [' is-published', 'Terbit'],
};
?>
<span class="status<?= $class ?>"><?= $label ?></span>
