<?php
// Bagian bawah halaman pengunjung

// Nomor WA ditampilkan dari NOMOR_WA_TOKO, contoh: 6281234567890 menjadi 0812-3456-7890
$nomorTampil = implode('-', str_split('0' . substr(NOMOR_WA_TOKO, 2), 4));
?>
    <footer class="pt-5 pb-3">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-5">
                    <h2 class="h5 fw-bold"><i class="bi bi-flower1"></i> Bing Bing Bouquet</h2>
                    <p class="small mb-0">Toko buket bunga online untuk wisuda, ulang tahun, anniversary, dan hadiah. Tersedia bunga asli, rajut, dan artificial.</p>
                </div>
                <div class="col-md-4">
                    <h2 class="h6 fw-bold">Kontak</h2>
                    <ul class="list-unstyled small mb-0">
                        <li><i class="bi bi-whatsapp"></i> <a href="https://wa.me/<?= NOMOR_WA_TOKO ?>" target="_blank"><?= e($nomorTampil) ?></a></li>
                        <li><i class="bi bi-instagram"></i> @bingbingbouquet</li>
                        <li><i class="bi bi-geo-alt"></i> Semarang, Jawa Tengah</li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h2 class="h6 fw-bold">Jam Operasional</h2>
                    <ul class="list-unstyled small mb-0">
                        <li>Senin – Sabtu: 08.00 – 20.00</li>
                        <li>Minggu: 09.00 – 17.00</li>
                    </ul>
                </div>
            </div>
            <hr>
            <p class="text-center small mb-0">&copy; 2026 Bing Bing Bouquet</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/script.js?v=<?= filemtime('assets/js/script.js') ?>"></script>
</body>
</html>
