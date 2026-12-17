<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<header class="page-title">
    <div class="container">
        <h1>Halaman tidak ditemukan</h1>
        <p>Alamat yang Anda buka tidak ada atau sudah dipindahkan.</p>
        <a class="btn btn-arrow mt-4" href="<?= site_url() ?>">Kembali ke beranda <i class="bi bi-arrow-right-circle-fill" aria-hidden="true"></i></a>
    </div>
</header>
<?= $this->endSection() ?>
