<?php
$levels = [
    'ahli'       => 'Ahli Perencana Keuangan Syariah',
    'ahli-madya' => 'Ahli Madya Perencana Keuangan Syariah',
    'ajun'       => 'Ajun Perencana Keuangan Syariah',
];
?>
<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<header class="page-title"><div class="container"><h1>Jenis dan Syarat Keanggotaan</h1></div></header>

<section class="section section-muted">
    <div class="container">
        <div class="row g-4">
        <?php foreach ($levels as $id => $name): ?>
            <div class="col-md-6 col-lg-4">
                <div class="member-link">
                    <h2><?= $name ?></h2>
                    <a class="btn btn-arrow" href="#<?= $id ?>">Lihat Persyaratannya <i class="bi bi-arrow-right-circle-fill" aria-hidden="true"></i></a>
                </div>
            </div>
        <?php endforeach ?>
        </div>
    </div>
</section>

<div class="container">
    <section class="requirement" id="ahli">
        <div class="row gy-4 gx-lg-5">
            <div class="col-lg-4"><h2><?= $levels['ahli'] ?></h2></div>
            <div class="col-lg-8">
                <ol>
                    <li>Berpendidikan formal minimal Sarjana (S1)</li>
                    <li>Memiliki pengetahuan yang memadai di bidang Perencanaan Keuangan Syariah Independen dibuktikan dengan:
                        <ol>
                            <li>Lulus program pendidikan profesi perencana keuangan Syariah independen di International Association of Registered Financial Association (IARFC Indonesia) dengan gelar RIFC (Registered Islamic Financial Consultant)</li>
                            <li>Lulus program pendidikan doktoral ekonomi Islam/manajemen bisnis Islam/hukum keluarga Islam dengan pemilihan tema disertasi tentang manajemen harta Islam atau perencanaan keuangan Syariah.</li>
                        </ol>
                    </li>
                    <li>Memiliki salah satu sertifikat kompetensi penunjang profesi yaitu;
                        <ol>
                            <li>Sertifikat kompetensi ASPM yang masih berlaku yang diterbitkan oleh LSP yang terdaftar di OJK.</li>
                            <li>Sertifikat pelatihan dasar muamalah maliyah dan Fatwa DSN-MUI dari DSN Institute</li>
                        </ol>
                    </li>
                    <li>Berpengalaman dalam bidang perencanaan keuangan Syariah minimal 5 tahun dibuktikan dengan tanggal lulus dari sertifikasi perencanaan keuangan Syariah terlama atau dari ijazah terakhir atau dari kegiatan pelatihan lainnya yang berhubungan dengan perencanaan keuangan Syariah.</li>
                    <li>Telah melaksanakan program pengabdian masyarakat secara sukarela terkait perencanaan keuangan Syariah minimal sebanyak 2 (dua) kali.</li>
                </ol>
            </div>
        </div>
    </section>

    <section class="requirement" id="ahli-madya">
        <div class="row gy-4 gx-lg-5">
            <div class="col-lg-4"><h2><?= $levels['ahli-madya'] ?></h2></div>
            <div class="col-lg-8">
                <ol>
                    <li>Berpendidikan formal minimal Diploma 3</li>
                    <li>Memiliki pengetahuan yang memadai di bidang Perencanaan Keuangan Syariah Independen dibuktikan dengan:
                        <ol>
                            <li>Lulus program pendidikan profesi perencana keuangan Syariah independen di International Association of Registered Financial Association (IARFC Indonesia) dengan gelar RIFA (Registered Islamic Financial Associate)</li>
                            <li>Lulus program pendidikan sarjana dan atau magister ekonomi Islam/manajemen bisnis Islam dengan pemilihan kepakaran / konsentrasi manajemen harta Islam atau perencanaan keuangan Islam</li>
                            <li>Lulus program pendidikan profesi perencana keuangan Syariah Independen yang diterbitkan oleh lembaga pendidikan profesi perencana keuangan Syariah di Malaysia</li>
                        </ol>
                    </li>
                </ol>
            </div>
        </div>
    </section>

    <section class="requirement" id="ajun">
        <div class="row gy-4 gx-lg-5">
            <div class="col-lg-4"><h2><?= $levels['ajun'] ?></h2></div>
            <div class="col-lg-8">
                <ol>
                    <li>Berpendidikan formal minimal SMA / Setara</li>
                    <li>Memiliki pengetahuan yang memadai di bidang Perencanaan Keuangan Syariah Independen dibuktikan dengan:
                        <ol>
                            <li>Lulus program pendidikan profesi perencana keuangan Syariah Independen di International Association of Registered Financial Association (IARFC Indonesia) dengan gelar CIMM (Certified Islamic Money Manager)</li>
                            <li>Lulus program pendidikan profesi perencana keuangan Syariah Independen di PT Lembaga Sertifikasi Perencanaan Keuangan (LSPK) yang bekerjasama dengan FPSB Indonesia dengan gelar AWPS (Associate Wealth Planner Syariah) dan atau WPS (Wealth Planning Sharia) / QWA (Qualified Waqf Advisor)</li>
                        </ol>
                    </li>
                </ol>
            </div>
        </div>
    </section>
</div>
<?= $this->endSection() ?>
