<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<header class="page-title"><div class="container"><h1>Tentang APKESINDO</h1></div></header>

<section class="section section-muted">
    <div class="container">
        <div class="row g-4 g-lg-5 align-items-center">
            <div class="col-lg-6 text-center">
                <img class="about-logo" src="<?= webpack_asset('app/images/logo-stacked.png') ?>" alt="Logo APKESINDO">
            </div>
            <div class="col-lg-6">
                <div class="about-card">
                    <p class="about-label">Apa itu APKESINDO?</p>
                    <h2>Asosiasi Profesi Perencana Keuangan Syariah Indonesia</h2>
                    <p>APKESINDO adalah sebuah asosiasi profesi perencana keuangan Syariah yang dibentuk oleh praktisi perencana keuangan dan penggiat ekonomi Syariah dari berbagai Lembaga di Indonesia. Berdiri secara verbal pada Juni 2022 di Jakarta.</p>
                    <a class="btn btn-arrow mt-3" href="<?= site_url('struktur-organisasi') ?>">Struktur Organisasi <i class="bi bi-arrow-right-circle-fill" aria-hidden="true"></i></a>
                </div>
            </div>
        </div>
        <div class="row g-4 g-lg-5 mt-lg-4">
            <div class="col-lg-6">
                <div class="about-card">
                    <p class="about-label">Tujuan APKESINDO</p>
                    <h2>Mengapa APKESINDO Berdiri?</h2>
                    <p>Tujuan berdirinya APKESINDO adalah sebagai asosiasi yang mendorong perencana keuangan Syariah mengembangkan dan memenuhi kualifikasi dari kompetensi yang dibutuhkan untuk menjalankan profesinya, memelihara kredibilitas moral dan etika profesi, serta membangun komunikasi dengan seluruh ekosistem ekonomi Syariah di Indonesia.</p>
                    <p>APKESINDO juga mengambil peranan untuk membantu pemerintah dalam meningkatkan literasi dan inklusi keuangan Syariah masyarakat Indonesia melalui dakwah ekonomi Syariah yang menyentuh kehidupan sehari-hari yaitu perencanaan keuangan dengan berlandaskan Islam sebagai <em>rahmatan lil alamin</em>.</p>
                    <a class="btn btn-arrow mt-3" href="#visi-misi">Visi &amp; Misi <i class="bi bi-arrow-right-circle-fill" aria-hidden="true"></i></a>
                </div>
            </div>
            <div class="col-lg-6">
                <img class="about-photo" src="<?= webpack_asset('app/images/about-writing.jpg') ?>" alt="Seseorang berhijab menulis di buku catatan" loading="lazy">
            </div>
        </div>
    </div>
</section>

<section class="section statement" id="visi-misi">
    <div class="container">
        <div class="row gy-3">
            <div class="col-lg-3"><h2>Visi Kami</h2></div>
            <div class="col-lg-9"><p>Menjadi wadah para perencana keuangan Syariah Indonesia yang professional, kompeten dan memiliki komitmen dalam mensosialisasikan perencanaan keuangan Syariah sesuai pandangan Al-quran, Hadis dan Ijtihad Ulama.</p></div>
        </div>
        <div class="row gy-3 mt-5">
            <div class="col-lg-3"><h2>Misi Kami</h2></div>
            <div class="col-lg-9">
                <ol class="ps-3">
                    <li>Menghimpun para perencana keuangan Syariah dari berbagai latar belakang pendidikan profesi yang professional, kompeten, memiliki komitmen dalam mensosialisasikan perencanaan keuangan Syariah dan dapat menjadi solusi permasalahan ekonomi umat.</li>
                    <li>Menetapkan standarisasi profesi dan kode etik profesi perencana keuangan Syariah di Indonesia</li>
                    <li>Membangun sinergi dengan seluruh stakeholder perekonomian Indonesia khususnya ekosistem ekonomi Syariah</li>
                </ol>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
