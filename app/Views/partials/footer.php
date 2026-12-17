<?php
$socials = array_filter([
    'Instagram' => ['bi-instagram', setting('instagram_url')],
    'Facebook'  => ['bi-facebook', setting('facebook_url')],
    'YouTube'   => ['bi-youtube', setting('youtube_url')],
    'LinkedIn'  => ['bi-linkedin', setting('linkedin_url')],
], static fn (array $social) => $social[1] !== '');
$email = setting('contact_email');
$phone = setting('contact_phone');
?>
<footer class="site-footer">
    <div class="container">
        <div class="row gy-5">
            <div class="col-lg-5">
                <img class="footer-logo" src="<?= setting_image('logo_footer') ?>" alt="<?= esc(setting('site_name'), 'attr') ?>" loading="lazy">
                <p class="mt-3 mb-0"><?= esc(setting('site_full_name')) ?></p>
            </div>
            <div class="col-md-7 col-lg-4">
                <h2>Alamat</h2>
                <address class="mb-0"><?= nl2br(esc(setting('address'))) ?></address>
            </div>
        <?php if ($email !== '' || $phone !== '' || $socials !== []): ?>
            <div class="col-md-5 col-lg-3">
                <h2>Kontak</h2>
                <ul>
                <?php if ($phone !== ''): ?>
                    <li><a href="https://wa.me/<?= esc($phone, 'attr') ?>" target="_blank" rel="noopener"><i class="bi bi-whatsapp" aria-hidden="true"></i>+<?= esc($phone) ?></a></li>
                <?php endif ?>
                <?php if ($email !== ''): ?>
                    <li><a href="mailto:<?= esc($email, 'attr') ?>"><i class="bi bi-envelope" aria-hidden="true"></i><?= esc($email) ?></a></li>
                <?php endif ?>
                <?php foreach ($socials as $name => [$icon, $url]): ?>
                    <li><a href="<?= esc($url, 'attr') ?>" target="_blank" rel="noopener"><i class="bi <?= $icon ?>" aria-hidden="true"></i><?= $name ?></a></li>
                <?php endforeach ?>
                </ul>
            </div>
        <?php endif ?>
        </div>
        <div class="footer-bottom">&copy; <?= date('Y') ?> <?= esc(setting('site_name')) ?>. <?= esc(setting('footer_copyright')) ?></div>
    </div>
</footer>
