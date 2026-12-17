<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<section class="hero">
    <div class="container">
        <div class="row align-items-center gy-5">
            <div class="col-lg-6">
                <h1><?= nl2br(esc(setting('home_title'))) ?></h1>
                <a class="btn btn-arrow" href="<?= site_url('tentang-kami') ?>"><?= esc(setting('home_button')) ?> <i class="bi bi-arrow-right-circle-fill" aria-hidden="true"></i></a>
            </div>
            <div class="col-lg-6 text-center text-lg-end order-first order-lg-last">
                <img src="<?= setting_image('home_image') ?>" alt="Logo <?= esc(setting('site_name'), 'attr') ?>">
            </div>
        </div>
    </div>
</section>

<section class="section section-muted history">
    <div class="container">
        <div class="row gy-5 gx-lg-5">
            <div class="col-lg-5">
                <div class="history-intro">
                    <img class="history-banner" src="<?= setting_image('home_history_1_image') ?>" alt="" loading="lazy">
                    <h2><?= esc(setting('home_history_1_title')) ?></h2>
                </div>
            </div>
            <div class="col-lg-7">
                <ol class="timeline">
                    <li><h3>1999</h3><p>Ilmu dan profesi perencana keuangan mulai dikenal di Indonesia.</p></li>
                    <li><h3>2000</h3><p>Mulai hadir sertifikasi dan pelatihan perencana keuangan dan organisasi-organisasi yang berhubungan dengan sertifikasi dan pelatihan, diantaranya yang masih berdiri hingga sekarang yaitu IARFC Indonesia (2003) dan FPSB Indonesia (2007).</p></li>
                    <li><h3>2004</h3><p>Sejalan dengan berkembangnya ilmu Ekonomi Syariah di Indonesia, ilmu perencanaan keuangan Syariah sendiri mulai diperkenalkan di Indonesia pada tahun 2004 dimulai dari persiapan modul oleh IARFC Indonesia dan workshop oleh Hijra Institute Indonesia yang terafiliasi dengan Hijra Institute Malaysia.</p></li>
                    <li><h3>2006</h3><p>IARFC Indonesia memperkenalkan ilmu perencanaan keuangan Syariah melalui modul khusus <em>Islamic Financial Planning</em>.</p></li>
                    <li><h3>2008</h3><p>IARFC Indonesia dengan resmi memperkenalkan satu-satunya pelatihan dan sertifikasi perencana keuangan Islam dengan gelar RIFA (<em>Registered Islamic Financial Associate</em>) yang terekognisi secara Internasional melalui IARFC Internasional.</p></li>
                    <li><h3>2009</h3><p>LSM Indonesia Sadar Finansial Islami (INSAFI) di Jawa Barat memperkenalkan ilmu perencanaan keuangan Syariah berasaskan hadis tiga sepertiga.</p></li>
                    <li><h3>2012</h3><p>STEI TAZKIA (Saat ini bernama Institut Agama Islam TAZKIA) menghadirkan program magister Ekonomi Syariah dengan konsentrasi <em>Islamic Wealth Management</em>. Menjadikan program magister Ekonomi Syariah satu-satunya yang memperkenalkan ilmu manajemen harta Islam.</p></li>
                    <li><h3>2014</h3><p>FPSB Indonesia bersama PT Lembaga Sertifikasi Perencanaan Keuangan menyusun modul pembelajaran untuk <em>Associate Wealth Planning</em> Syariah.</p></li>
                    <li>
                        <h3>2021</h3>
                        <p>IARFC Indonesia memperkenalkan departemen Syariah yang khusus mensyiarkan ilmu perencanaan keuangan Syariah melalui tingkatan pemula dengan gelar CIMM (Certified Islamic Money Manager) dan tingkatan mahir dengan gelar (Registered Islamic Financial Consultant). FPSB Indonesia bersama PT Lembaga Sertifikasi Perencanaan Keuangan juga meluncurkan modul <em>Associate Wealth Planning</em> Syariah dengan gelar khusus AWPS pada tahun 2021 dan gelar QWA (Qualified Waqf Advisor) terkait wakaf pada tahun 2023.</p>
                        <p>Saat ini, ilmu perencanaan keuangan Syariah di Indonesia didominasi oleh pemahaman ilmu yang dibawa oleh para perencana keuangan konvensional di Indonesia dan para sarjana Ekonomi Islam/Syariah yang melanjutkan mempelajari ilmu perencanaan keuangan Islam di Malaysia.</p>
                    </li>
                </ol>
            </div>
        </div>
    </div>
</section>

<section class="section history">
    <div class="container">
        <div class="row gy-5 gx-lg-5">
            <div class="col-lg-5">
                <div class="history-intro">
                    <img class="history-banner" src="<?= setting_image('home_history_2_image') ?>" alt="" loading="lazy">
                    <h2><?= esc(setting('home_history_2_title')) ?></h2>
                </div>
            </div>
            <div class="col-lg-7">
                <ol class="timeline">
                    <li><h3>2008</h3><p>Profesi perencana keuangan Syariah praktis mulai diperkenalkan kepada masyarakat Indonesia dengan gelar sertifikasi profesi RIFA (Registered Islamic Financial Associate) dari IARFC Indonesia. Adapun beberapa sarjana dan master ekonomi Islam dalam dan luar negeri dengan pendekatan pemahaman masing-masing mengklaim sebagai perencana keuangan Syariah.</p></li>
                    <li>
                        <h3>2012</h3>
                        <p>Para perencana keuangan Syariah akhirnya sebagian tergabung dengan APERKEI (Asosiasi Perencana Keuangan Indonesia).</p>
                        <p>Semakin berkembangnya ilmu dan industry ekonomi Syariah di Indonesia menstimulus perkembangan ilmu dan industry perencana keuangan Syariah di Indonesia. KNEKS sebagai Komite khusus dibawah Presiden bahkan mencanangkan <em>halal life style</em> sebagai target perkembangan ekonomi Islam. Termasuk semakin banyaknya perencana keuangan yang mengaku sebagai perencana keuangan Syariah memberikan pemahaman perencanaan keuangan Syariah dimedia padahal tidak memiliki kapasitas keilmuan Syariah yang memadai. Perkembangan inilah yang direspon oleh para perencana keuangan Syariah Indonesia yang sebelumnya tergabung bersama APERKEI untuk membentuk asosiasi mandiri yang berfokus khusus untuk mewadahi para perencana keuangan Syariah di Indonesia. Berbeda dengan perencana keuangan konvensional yang secara keilmuan telah terbentuk standarisasi keilmuan yang sama, para perencana keuangan Syariah ini masih banyak perbedaan pandangan dan standarisasi proses perencanaan keuangan sehingga sangat mempengaruhi implementasi di masyarakat.</p>
                    </li>
                    <li><h3>2022</h3><p>Akhirnya pada Juni 2022 dengan kesepahaman bersama terbentuk Asosiasi Perencana Keuangan Syariah Indonesia, dengan harapan dapat menjadi wadah para perencana keuangan Syariah professional yang memiliki kapasitas keilmuan Syariah yang memadai agar tidak menyesatkan masyarakat Indonesia.</p></li>
                </ol>
            </div>
        </div>
    </div>
</section>

<section class="section section-muted hadith">
    <div class="container">
        <div class="row gy-4 gx-lg-5">
            <div class="col-lg-4">
                <h2>Rasulullah sholallohu &lsquo;alaihi wassallam bersabda&mdash;</h2>
            </div>
            <div class="col-lg-8">
                <div class="hadith-card">
                    <blockquote><em>Sesungguhnya Allah tidak akan mencabut ilmu dari hamba-hambaNya sekaligus, tetapi Dia akan mencabut ilmu dengan mematikan para ulama&rsquo;. Sehingga ketika Allah tidak menyisakan seorang &lsquo;alim-pun, orang-orang-pun mengangkat pemimpin-pemimpin yang bodoh. Lalu para pemimpin itu ditanya, kemudian <strong>mereka berfatwa tanpa ilmu</strong>, sehingga mereka menjadi sesat dan menyesatkan orang lain</em>. (HSR. Bukhari no:100, Muslim, dan lainnya)</blockquote>
                    <p>Hadits ini menunjukkan bahwa &ldquo;Barangsiapa tidak berilmu dan menjawab pertanyaan yang diajukan kepadanya dengan tanpa ilmu, dan mengqias (membandingkan) dengan akalnya, sehingga mengharamkan apa yang Allah halalkan dengan kebodohan, dan menghalalkan apa yang Allah haramkan dengan tanpa dia ketahui, maka inilah orang yang mengqias dengan akalnya, sehingga dia sesat dan menyesatkan.&rdquo;</p>
                    <p class="hadith-source">(Shahih Jami&rsquo;il Ilmi Wa Fadhlihi, hal: 415, karya Al-Hafizh Ibnu Abdil Barr, diringkas oleh Syeikh Abul Asybal Az-Zuhairi)</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php if ($blogs !== []): ?>
<section class="section">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <h2 class="m-0"><?= esc(setting('home_blog_title')) ?></h2>
            <a href="<?= site_url('blog') ?>">Lihat semua</a>
        </div>
        <div class="row g-4">
        <?php foreach ($blogs as $blog): ?>
            <div class="col-md-6 col-lg-4"><?= view('partials/blog_card', ['blog' => $blog, 'heading' => 'h3']) ?></div>
        <?php endforeach ?>
        </div>
    </div>
</section>
<?php endif ?>
<?= $this->endSection() ?>
