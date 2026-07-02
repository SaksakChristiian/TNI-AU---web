</main>

<footer class="site-footer">
    <div class="wrap footer-grid">
        <div class="footer-col footer-brand">
            <div class="footer-logo">
                <svg viewBox="0 0 48 48" width="36" height="36">
                    <circle cx="24" cy="24" r="22" fill="none" stroke="#C9A544" stroke-width="1.5"/>
                    <path d="M24 8 L28 22 L44 24 L28 26 L24 40 L20 26 L4 24 L20 22 Z" fill="#C9A544"/>
                </svg>
                <span>TNI Angkatan Udara</span>
            </div>
            <p>Situs resmi Tentara Nasional Indonesia Angkatan Udara. Menjaga kedaulatan negara di ruang udara, siber, dan antariksa.</p>
        </div>

        <div class="footer-col">
            <h4>Jelajahi</h4>
            <ul>
                <?php foreach ($navItems as $file => $label): ?>
                <li><a href="<?= $file ?>"><?= htmlspecialchars($label) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="footer-col">
            <h4>Tautan Terkait</h4>
            <ul>
                <li><a href="#">TNI (Pusat)</a></li>
                <li><a href="#">TNI Angkatan Darat</a></li>
                <li><a href="#">TNI Angkatan Laut</a></li>
                <li><a href="#">Kementerian Pertahanan</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h4>Kontak</h4>
            <ul class="footer-contact">
                <li>Dinas Penerangan TNI AU<br>Mabes AU Cilangkap, Gedung B1 Lt. 1<br>Jakarta Timur 13870</li>
                <li><a href="mailto:humas@tni-au.mil.id">humas@tni-au.mil.id</a></li>
            </ul>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="wrap footer-bottom-inner">
            <span>&copy; <?= date("Y") ?> TNI Angkatan Udara. Seluruh hak cipta dilindungi.</span>
            <span class="footer-motto">"Angkatan perang Republik Indonesia adalah satu-satunya hak milik nasional yang masih utuh."</span>
        </div>
    </div>
</footer>

<button id="backToTop" class="back-to-top" aria-label="Kembali ke atas">↑</button>

<script src="assets/js/main.js"></script>
</body>
</html>
