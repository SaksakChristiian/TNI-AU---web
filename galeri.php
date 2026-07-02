<?php
$pageTitle = "Galeri";
$pageDesc  = "Dokumentasi kegiatan, latihan, dan operasi TNI Angkatan Udara.";
require_once __DIR__ . '/includes/header.php';

$kategoriUnik = array_values(array_unique(array_column($galeriList, 'kategori')));
?>

<section class="page-hero">
    <div class="wrap">
        <span class="eyebrow">Dokumentasi</span>
        <h1>Galeri Kegiatan</h1>
        <div class="breadcrumb"><a href="index.php">Beranda</a> / Galeri</div>
    </div>
</section>

<section>
    <div class="wrap">
        <div class="filter-row reveal" data-filter-group>
            <button class="filter-pill active" data-filter="semua">Semua</button>
            <?php foreach ($kategoriUnik as $k): ?>
            <button class="filter-pill" data-filter="<?= htmlspecialchars($k) ?>"><?= htmlspecialchars($k) ?></button>
            <?php endforeach; ?>
        </div>

        <div class="gallery-grid stagger">
            <?php $i = 0; foreach ($galeriList as $item): $i++; ?>
            <div class="gallery-item reveal" style="--i:<?= $i ?>; background-color: <?= $item['warna'] ?>;" data-filter-item="<?= htmlspecialchars($item['kategori']) ?>">
                <span><?= htmlspecialchars($item['judul']) ?></span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
