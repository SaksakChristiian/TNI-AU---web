<?php
$pageTitle = "Beranda";
$pageDesc  = "Situs resmi TNI Angkatan Udara — berita, profil, rekrutmen, dan informasi kedirgantaraan pertahanan Indonesia.";
require_once __DIR__ . '/includes/header.php';
?>

<!-- ===== HERO ===== -->
<section class="hero">
    <div class="hero-radar" aria-hidden="true">
        <div class="radar-sweep"></div>
    </div>
    <div class="wrap hero-inner">
        <span class="eyebrow"><span class="dot-live"></span> Siaga Kedaulatan Udara 24/7</span>
        <h1>Menjaga <span>Ruang Udara</span>, Siber, dan Antariksa Republik Indonesia</h1>
        <p class="lede">Situs resmi Tentara Nasional Indonesia Angkatan Udara. Menghadirkan informasi kedirgantaraan, kekuatan pertahanan, dan pengabdian prajurit untuk kedaulatan bangsa.</p>
        <div class="hero-actions">
            <a href="rekrutmen.php" class="btn btn-primary">Bergabung Jadi Prajurit</a>
            <a href="profil.php" class="btn btn-ghost">Kenali TNI AU</a>
        </div>
    </div>
</section>

<!-- ===== STAT STRIP ===== -->
<div class="stat-strip">
    <div class="wrap">
        <div class="stat-grid reveal">
            <?php foreach ($statList as $s): ?>
            <div class="stat-item">
                <div class="stat-num" data-count="<?= (int)$s['angka'] ?>"><?= (int)$s['angka'] ?><span class="suffix"><?= htmlspecialchars($s['suffix']) ?></span></div>
                <div class="stat-label"><?= htmlspecialchars($s['label']) ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- ===== BERITA TERKINI ===== -->
<section>
    <div class="wrap">
        <div class="section-head reveal">
            <div>
                <span class="section-tag">Ruang Informasi</span>
                <h2>Berita Terkini</h2>
                <p>Perkembangan kegiatan, operasi, dan pembinaan prajurit TNI Angkatan Udara.</p>
            </div>
            <a href="berita.php" class="link-more">Lihat Semua Berita →</a>
        </div>

        <div class="news-grid stagger">
            <?php $i = 0; foreach (array_slice($beritaList, 0, 3) as $b): $i++; ?>
            <a href="berita.php?id=<?= $b['id'] ?>" class="news-card reveal" style="--i:<?= $i ?>">
                <div class="news-media" style="background-color: <?= $b['img_bg'] ?>;">
                    <span class="news-tag"><?= htmlspecialchars($b['kategori']) ?></span>
                </div>
                <div class="news-body">
                    <span class="news-date"><?= htmlspecialchars($b['tanggal']) ?></span>
                    <h3><?= htmlspecialchars($b['judul']) ?></h3>
                    <p><?= htmlspecialchars($b['ringkas']) ?></p>
                    <span class="news-read">Baca selengkapnya →</span>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ===== PROFIL SINGKAT ===== -->
<section class="about-strip">
    <div class="wrap about-grid">
        <div class="about-visual reveal">
            <svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
                <circle cx="100" cy="100" r="92" fill="none" stroke="#C9A544" stroke-width="1"/>
                <circle cx="100" cy="100" r="68" fill="none" stroke="#C9A544" stroke-width="1" opacity=".6"/>
                <path d="M100 20 L112 88 L180 100 L112 112 L100 180 L88 112 L20 100 L88 88 Z" fill="#C9A544"/>
                <circle cx="100" cy="100" r="16" fill="#0A1628" stroke="#C9A544" stroke-width="1.5"/>
            </svg>
        </div>
        <div class="about-copy reveal">
            <span class="section-tag">Tentang Kami</span>
            <h2>Angkatan Udara Yang AMPUH dan Berdaya Gentar</h2>
            <p>TNI Angkatan Udara merupakan matra udara Tentara Nasional Indonesia yang bertugas menegakkan kedaulatan negara di ruang udara nasional, melindungi wilayah udara, dan mempertahankan kejayaan bangsa dari ancaman melalui laut, darat, dan udara.</p>
            <ul class="about-list">
                <li>Menegakkan hukum dan menjaga keamanan di wilayah yurisdiksi udara nasional.</li>
                <li>Melaksanakan tugas TNI matra udara dalam kebijakan dan strategi pertahanan negara.</li>
                <li>Mengembangkan kekuatan udara yang profesional, modern, dan berdaya gentar.</li>
            </ul>
            <a href="profil.php" class="btn btn-primary" style="margin-top:26px;">Selengkapnya Tentang Kami</a>
        </div>
    </div>
</section>

<!-- ===== CTA REKRUTMEN ===== -->
<section class="cta-band">
    <div class="wrap cta-inner reveal">
        <div>
            <h2>Siap Mengawal Dirgantara Indonesia?</h2>
            <p>Bergabunglah sebagai prajurit TNI Angkatan Udara dan ambil bagian membangun kekuatan udara yang tangguh untuk masa depan bangsa.</p>
        </div>
        <a href="rekrutmen.php" class="btn btn-primary">Daftar Sekarang →</a>
    </div>
</section>

<!-- ===== GALERI PREVIEW ===== -->
<section>
    <div class="wrap">
        <div class="section-head reveal">
            <div>
                <span class="section-tag">Dokumentasi</span>
                <h2>Galeri Kegiatan</h2>
                <p>Momen operasi, latihan, dan pengabdian prajurit di seluruh penjuru negeri.</p>
            </div>
            <a href="galeri.php" class="link-more">Buka Galeri →</a>
        </div>
        <div class="gallery-grid stagger">
            <?php $g = 0; foreach (array_slice($galeriList, 0, 4) as $item): $g++; ?>
            <div class="gallery-item reveal" style="--i:<?= $g ?>; background-color: <?= $item['warna'] ?>;">
                <span><?= htmlspecialchars($item['judul']) ?></span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
