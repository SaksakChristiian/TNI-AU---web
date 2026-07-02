<?php
$pageTitle = "Kontak";
$pageDesc  = "Informasi kontak dan formulir pengaduan publik TNI Angkatan Udara.";
require_once __DIR__ . '/includes/header.php';

// ---------- Proses form kontak (sisi server) ----------
$formSuccess = false;
$formErrors  = [];
$old = ["nama" => "", "email" => "", "telepon" => "", "topik" => "", "pesan" => ""];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_submit'])) {
    $old['nama']    = trim($_POST['nama'] ?? '');
    $old['email']   = trim($_POST['email'] ?? '');
    $old['telepon'] = trim($_POST['telepon'] ?? '');
    $old['topik']   = trim($_POST['topik'] ?? '');
    $old['pesan']   = trim($_POST['pesan'] ?? '');

    if ($old['nama'] === '')  { $formErrors[] = "Nama wajib diisi."; }
    if ($old['email'] === '' || !filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $formErrors[] = "Email tidak valid.";
    }
    if ($old['pesan'] === '') { $formErrors[] = "Pesan tidak boleh kosong."; }

    if (empty($formErrors)) {
        // Di lingkungan produksi, kirim melalui mail()/SMTP atau simpan ke database di sini.
        // Contoh: mail('humas@tni-au.mil.id', 'Pengaduan: '.$old['topik'], $old['pesan']);
        $formSuccess = true;
        $old = ["nama" => "", "email" => "", "telepon" => "", "topik" => "", "pesan" => ""];
    }
}
?>

<section class="page-hero">
    <div class="wrap">
        <span class="eyebrow">Layanan Publik</span>
        <h1>Hubungi Kami</h1>
        <div class="breadcrumb"><a href="index.php">Beranda</a> / Kontak</div>
    </div>
</section>

<section>
    <div class="wrap contact-grid">
        <div class="reveal">
            <h2 style="margin-bottom:24px;">Informasi Kontak</h2>

            <div class="contact-info-card">
                <div class="contact-icon">📍</div>
                <div>
                    <h4>Alamat</h4>
                    <p>Dinas Penerangan TNI Angkatan Udara<br>Mabes AU Cilangkap, Gedung B1 Lantai 1<br>Jakarta Timur 13870, Indonesia</p>
                </div>
            </div>

            <div class="contact-info-card">
                <div class="contact-icon">✉️</div>
                <div>
                    <h4>Email</h4>
                    <p><a href="mailto:humas@tni-au.mil.id">humas@tni-au.mil.id</a></p>
                </div>
            </div>

            <div class="contact-info-card">
                <div class="contact-icon">☎️</div>
                <div>
                    <h4>Layanan Telepon</h4>
                    <p>Senin – Jumat, 08.00 – 16.00 WIB</p>
                </div>
            </div>

            <div class="map-embed" style="margin-top:24px;">
                Peta lokasi — Mabes TNI AU, Cilangkap
            </div>
        </div>

        <div class="reveal">
            <div class="form-card">
                <h2 style="margin-bottom:6px;">Formulir Pengaduan</h2>
                <p style="color:var(--muted); margin-bottom:24px; font-size:.92rem;">Sampaikan pertanyaan, saran, atau pengaduan Anda kepada kami.</p>

                <?php if ($formSuccess): ?>
                <div class="alert-success">✓ Pesan Anda berhasil terkirim. Tim kami akan segera menindaklanjuti.</div>
                <?php endif; ?>

                <?php if (!empty($formErrors)): ?>
                <div class="alert-success" style="background:#FBEAEA; border-color:#F0C2C2; color:#B4233A;">
                    <?= implode('<br>', array_map('htmlspecialchars', $formErrors)) ?>
                </div>
                <?php endif; ?>

                <form id="contactForm" method="POST" action="kontak.php#konten" novalidate>
                    <div class="form-two">
                        <div class="form-row">
                            <label for="nama">Nama Lengkap *</label>
                            <input type="text" id="nama" name="nama" required value="<?= htmlspecialchars($old['nama']) ?>">
                        </div>
                        <div class="form-row">
                            <label for="email">Email *</label>
                            <input type="email" id="email" name="email" required value="<?= htmlspecialchars($old['email']) ?>">
                        </div>
                    </div>
                    <div class="form-two">
                        <div class="form-row">
                            <label for="telepon">Nomor Telepon</label>
                            <input type="tel" id="telepon" name="telepon" value="<?= htmlspecialchars($old['telepon']) ?>">
                        </div>
                        <div class="form-row">
                            <label for="topik">Topik</label>
                            <select id="topik" name="topik">
                                <option value="Informasi Umum" <?= $old['topik']==='Informasi Umum'?'selected':'' ?>>Informasi Umum</option>
                                <option value="Rekrutmen" <?= $old['topik']==='Rekrutmen'?'selected':'' ?>>Rekrutmen</option>
                                <option value="Pengaduan" <?= $old['topik']==='Pengaduan'?'selected':'' ?>>Pengaduan</option>
                                <option value="Kerja Sama" <?= $old['topik']==='Kerja Sama'?'selected':'' ?>>Kerja Sama</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-row">
                        <label for="pesan">Pesan *</label>
                        <textarea id="pesan" name="pesan" required><?= htmlspecialchars($old['pesan']) ?></textarea>
                    </div>
                    <button type="submit" name="contact_submit" value="1" class="btn btn-primary" style="width:100%; justify-content:center;">Kirim Pesan</button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
