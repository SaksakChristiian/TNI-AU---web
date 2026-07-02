<?php
$pageTitle = "Berita";
$pageDesc  = "Kumpulan berita dan kegiatan TNI Angkatan Udara terkini.";
require_once __DIR__ . '/includes/header.php';

// Cek apakah ada permintaan detail berita via ?id=
$detailId = isset($_GET['id']) ? (int)$_GET['id'] : null;
$detail = null;
if ($detailId) {
    foreach ($beritaList as $b) {
        if ($b['id'] === $detailId) { $detail = $b; break; }
    }
}

// Kumpulkan kategori unik untuk filter pill
$kategoriUnik = array_values(array_unique(array_column($beritaList, 'kategori')));
?>

<section class="page-hero">
    <div class="wrap">
        <span class="eyebrow">Ruang Informasi</span>
        <h1><?= $detail ? htmlspecialchars($detail['judul']) : 'Berita &amp; Kegiatan' ?></h1>
        <div class="breadcrumb"><a href="index.php">Beranda</a> / <a href="berita.php">Berita</a><?= $detail ? ' / Detail' : '' ?></div>
    </div>
</section>

<?php if ($detail): ?>

<!-- ===== TAMPILAN DETAIL BERITA ===== -->
<section>
    <div class="wrap" style="max-width:820px;">
        <a href="berita.php" class="link-more reveal" style="margin-bottom:28px; display:inline-flex;">← Kembali ke Daftar Berita</a>
        <div class="news-media reveal" style="height:280px; border-radius:var(--radius); background-color:<?= $detail['img_bg'] ?>; margin-bottom:28px;">
            <span class="news-tag"><?= htmlspecialchars($detail['kategori']) ?></span>
        </div>
        <span class="news-date reveal"><?= htmlspecialchars($detail['tanggal']) ?></span>
        <h2 class="reveal" style="margin:12px 0 20px; font-size:1.7rem;"><?= htmlspecialchars($detail['judul']) ?></h2>
        <p class="reveal" style="color:var(--muted); font-size:1.05rem; line-height:1.85; margin-bottom:18px;">
            <?= htmlspecialchars($detail['ringkas']) ?>
        </p>
        <p class="reveal" style="color:var(--muted); font-size:1.05rem; line-height:1.85;">
            Dinas Penerangan TNI Angkatan Udara akan terus menginformasikan perkembangan kegiatan ini kepada masyarakat melalui kanal resmi. Untuk informasi lebih lanjut, masyarakat dapat menghubungi bagian humas TNI Angkatan Udara.
        </p>
    </div>
</section>

<?php else: ?>

<!-- ===== DAFTAR BERITA + FILTER ===== -->
<section>
    <div class="wrap">
        <div class="filter-row reveal" data-filter-group>
            <button class="filter-pill active" data-filter="semua">Semua</button>
            <?php foreach ($kategoriUnik as $k): ?>
            <button class="filter-pill" data-filter="<?= htmlspecialchars($k) ?>"><?= htmlspecialchars($k) ?></button>
            <?php endforeach; ?>
        </div>

        <div class="news-grid stagger">
            <?php $i = 0; foreach ($beritaList as $b): $i++; ?>
            <a href="berita.php?id=<?= $b['id'] ?>" class="news-card reveal" style="--i:<?= $i ?>" data-filter-item="<?= htmlspecialchars($b['kategori']) ?>">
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

<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
