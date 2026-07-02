<?php
/**
 * config.php
 * Konfigurasi dasar situs: identitas, menu navigasi, dan data konten.
 * Semua halaman memanggil file ini di baris paling atas.
 */

$siteName    = "TNI Angkatan Udara";
$siteShort   = "TNI AU";
$siteTagline = "Swa Bhuwana Paksa";
$siteDesc    = "Situs resmi Tentara Nasional Indonesia Angkatan Udara — menjaga kedaulatan di ruang udara, siber, dan antariksa.";

// Menu navigasi utama. Key = file tujuan, Value = label yang tampil.
$navItems = [
    "index.php"     => "Beranda",
    "profil.php"    => "Profil",
    "berita.php"    => "Berita",
    "galeri.php"    => "Galeri",
    "rekrutmen.php" => "Rekrutmen",
    "kontak.php"    => "Kontak",
];

// Data berita — dipakai di index.php (ringkas) dan berita.php (lengkap)
$beritaList = [
    [
        "id" => 1,
        "kategori" => "Pusat",
        "judul" => "Perkuat Pembinaan Olahraga Militer, Kasau Kukuhkan Pengurus KOMIAU",
        "ringkas" => "Kepala Staf Angkatan Udara mengukuhkan jajaran pengurus baru Komite Olahraga Militer Angkatan Udara guna mendorong prestasi dan kebugaran prajurit.",
        "tanggal" => "23 Feb 2026",
        "img_bg" => "#123058",
    ],
    [
        "id" => 2,
        "kategori" => "Pusat",
        "judul" => "Dorong Peningkatan Profesionalisme Personel, Gedung Baru Diresmikan",
        "ringkas" => "Peresmian gedung pendidikan personel menjadi bagian dari upaya berkelanjutan meningkatkan kualitas sumber daya manusia prajurit dan PNS TNI AU.",
        "tanggal" => "20 Feb 2026",
        "img_bg" => "#1c3f6e",
    ],
    [
        "id" => 3,
        "kategori" => "Internasional",
        "judul" => "Perkuat Diplomasi Pertahanan dan Kedirgantaraan Kawasan",
        "ringkas" => "TNI Angkatan Udara terus memperkuat kerja sama pertahanan udara dengan negara sahabat sebagai bagian dari diplomasi kedirgantaraan.",
        "tanggal" => "20 Feb 2026",
        "img_bg" => "#0e2645",
    ],
    [
        "id" => 4,
        "kategori" => "Kemanusiaan",
        "judul" => "Dukungan Moril untuk Keluarga Prajurit yang Gugur dalam Tugas",
        "ringkas" => "TNI Angkatan Udara memberikan dukungan moril dan santunan kepada keluarga prajurit yang gugur saat menjalankan tugas negara.",
        "tanggal" => "23 Feb 2026",
        "img_bg" => "#22436f",
    ],
    [
        "id" => 5,
        "kategori" => "Doktrin",
        "judul" => "Sempurnakan Doktrin Sebagai Bagian Pengembangan Kekuatan",
        "ringkas" => "Penyempurnaan doktrin dilakukan agar strategi dan taktik operasi udara terus relevan dengan dinamika ancaman masa kini.",
        "tanggal" => "24 Feb 2026",
        "img_bg" => "#153356",
    ],
    [
        "id" => 6,
        "kategori" => "Kotama",
        "judul" => "Komandan Lanud Sultan Hasanuddin Hadiri Kegiatan Pembinaan Satuan",
        "ringkas" => "Kunjungan kerja dilakukan guna memastikan kesiapan operasional dan pembinaan personel di jajaran Lanud Sultan Hasanuddin.",
        "tanggal" => "18 Feb 2026",
        "img_bg" => "#1a3a63",
    ],
];

// Statistik singkat untuk beranda (angka ilustratif)
$statList = [
    ["angka" => "10", "suffix" => "+", "label" => "Komando Operasi"],
    ["angka" => "35", "suffix" => "+", "label" => "Pangkalan Udara"],
    ["angka" => "70", "suffix" => "+", "label" => "Tahun Pengabdian"],
    ["angka" => "24", "suffix" => "/7", "label" => "Siaga Tempur Udara"],
];

// Data galeri sederhana
$galeriList = [
    ["judul" => "Latihan Tempur Udara Gabungan", "kategori" => "Latihan", "warna" => "#123058"],
    ["judul" => "Formasi Terbang Jupiter Aerobatic Team", "kategori" => "Atraksi", "warna" => "#1c3f6e"],
    ["judul" => "Upacara Serah Terima Jabatan", "kategori" => "Seremoni", "warna" => "#0e2645"],
    ["judul" => "Pendidikan Dasar Bintara PK", "kategori" => "Pendidikan", "warna" => "#22436f"],
    ["judul" => "Bakti Sosial Prajurit di Wilayah 3T", "kategori" => "Kemanusiaan", "warna" => "#153356"],
    ["judul" => "Pemeliharaan Alutsista di Skadron Teknik", "kategori" => "Operasional", "warna" => "#1a3a63"],
    ["judul" => "Kunjungan Kerja Pimpinan ke Lanud Daerah", "kategori" => "Kunjungan", "warna" => "#0f2b4d"],
    ["judul" => "Wisuda Taruna Akademi Angkatan Udara", "kategori" => "Pendidikan", "warna" => "#1f4272"],
];

// Fungsi kecil untuk menandai menu aktif berdasarkan file saat ini
function isActivePage($file) {
    return basename($_SERVER['PHP_SELF']) === $file ? 'active' : '';
}
