<?php
require_once 'config/fungsi.php';

// Mengambil semua produk, yang terbaru tampil paling atas
$query  = 'SELECT * FROM produk ORDER BY id_produk DESC';
$hasil  = mysqli_query($koneksi, $query);
$produk = mysqli_fetch_all($hasil, MYSQLI_ASSOC);

$judulHalaman = 'Pemesanan Buket Bunga Online';
require 'partials/header.php';
?>

    <section class="hero hero-video text-center">
        <!-- Video latar tanpa suara, diputar berulang di belakang judul -->
        <video class="video-hero" autoplay muted loop playsinline aria-hidden="true">
            <source src="assets/video/hero.mp4" type="video/mp4">
        </video>
        <div class="lapisan-hero"></div>

        <div class="container isi-hero">
            <h1 class="fw-bold">Buket Bunga untuk Setiap Momen</h1>
            <p class="lead mb-4">Bunga asli, rajut, dan artificial untuk wisuda, ulang tahun, anniversary, dan hadiah.</p>
            <a href="#katalog" class="btn btn-pink btn-lg px-4">
                <i class="bi bi-flower2"></i> Lihat Katalog
            </a>
        </div>
    </section>

    <main class="flex-grow-1">
    <div class="container my-5" id="katalog">
        <h2 class="judul-bagian text-center mb-4">Katalog Buket</h2>

        <section class="filter-box mb-4">
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="cari" class="form-label">Cari Buket</label>
                    <input type="text" id="cari" class="form-control" placeholder="Ketik nama buket...">
                </div>
                <div class="col-md-4">
                    <label for="filterJenis" class="form-label">Jenis Bunga</label>
                    <select id="filterJenis" class="form-select">
                        <option value="">Semua Jenis</option>
                        <?php foreach (DAFTAR_JENIS as $jenis): ?>
                            <option value="<?= $jenis ?>"><?= $jenis ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="filterAcara" class="form-label">Kategori Acara</label>
                    <select id="filterAcara" class="form-select">
                        <option value="">Semua Acara</option>
                        <?php foreach (DAFTAR_ACARA as $acara): ?>
                            <option value="<?= $acara ?>"><?= $acara ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </section>

        <section>
            <div class="row g-4" id="daftarProduk">
                <?php foreach ($produk as $item): ?>
                    <article class="col-sm-6 col-lg-4 kartu-produk"
                             data-nama="<?= htmlspecialchars(strtolower($item['nama_buket'])) ?>"
                             data-jenis="<?= htmlspecialchars($item['jenis_bunga']) ?>"
                             data-acara="<?= htmlspecialchars($item['kategori_acara']) ?>">
                        <div class="card h-100 border-0 shadow-sm">
                            <img src="assets/img/produk/<?= htmlspecialchars($item['gambar']) ?>"
                                 class="card-img-top foto-produk"
                                 alt="<?= htmlspecialchars($item['nama_buket']) ?>"
                                 data-deskripsi="<?= htmlspecialchars($item['deskripsi']) ?>"
                                 onerror="this.onerror=null; this.src='assets/img/placeholder.svg'">
                            <div class="card-body d-flex flex-column">
                                <div class="mb-2">
                                    <span class="badge badge-jenis"><?= htmlspecialchars($item['jenis_bunga']) ?></span>
                                    <span class="badge text-bg-light"><?= htmlspecialchars($item['kategori_acara']) ?></span>
                                </div>
                                <h3 class="h5 card-title"><?= htmlspecialchars($item['nama_buket']) ?></h3>
                                <p class="harga mb-3">Rp<?= number_format($item['harga'], 0, ',', '.') ?></p>
                                <a href="pesan.php?id=<?= (int) $item['id_produk'] ?>" class="btn btn-pink mt-auto">
                                    <i class="bi bi-bag-heart"></i> Pesan Sekarang
                                </a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <div id="pesanKosong" class="pesan-kosong text-center d-none">
                <i class="bi bi-search-heart"></i>
                <p class="mb-0">Buket yang kamu cari tidak ditemukan. Coba kata kunci atau filter lain.</p>
            </div>
        </section>
    </div>

    <section class="keunggulan py-5" id="keunggulan">
        <div class="container">
            <h2 class="judul-bagian text-center mb-4">Kenapa Bing Bing Bouquet?</h2>
            <div class="row g-4 text-center">
                <div class="col-md-4">
                    <div class="kotak-info h-100">
                        <i class="bi bi-flower3"></i>
                        <h3 class="h5 mt-3">Tiga Pilihan Bunga</h3>
                        <p class="mb-0">Bunga asli yang segar, bunga rajut yang tahan lama, dan bunga artificial yang praktis.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="kotak-info h-100">
                        <i class="bi bi-calendar-heart"></i>
                        <h3 class="h5 mt-3">Atur Tanggal Kirim</h3>
                        <p class="mb-0">Pilih tanggal pengiriman sesuai hari acara supaya buket datang tepat waktu.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="kotak-info h-100">
                        <i class="bi bi-envelope-paper-heart"></i>
                        <h3 class="h5 mt-3">Kartu Ucapan Gratis</h3>
                        <p class="mb-0">Tulis pesan spesialmu, kami sertakan kartu ucapan di setiap buket.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="cara-pesan py-5" id="cara-pesan">
        <div class="container">
            <h2 class="judul-bagian text-center mb-4">Cara Memesan</h2>
            <div class="row g-4 text-center">
                <div class="col-6 col-md-3">
                    <div class="nomor-langkah">1</div>
                    <h3 class="h6 mt-3">Pilih Buket</h3>
                    <p class="small mb-0">Cari buket di katalog sesuai jenis bunga dan acara.</p>
                </div>
                <div class="col-6 col-md-3">
                    <div class="nomor-langkah">2</div>
                    <h3 class="h6 mt-3">Isi Form Pesanan</h3>
                    <p class="small mb-0">Klik "Pesan Sekarang", lalu isi data dan tanggal kirim.</p>
                </div>
                <div class="col-6 col-md-3">
                    <div class="nomor-langkah">3</div>
                    <h3 class="h6 mt-3">Konfirmasi</h3>
                    <p class="small mb-0">Admin menghubungi lewat WhatsApp untuk konfirmasi pesanan.</p>
                </div>
                <div class="col-6 col-md-3">
                    <div class="nomor-langkah">4</div>
                    <h3 class="h6 mt-3">Buket Dikirim</h3>
                    <p class="small mb-0">Buket diantar sesuai tanggal yang kamu pilih.</p>
                </div>
            </div>
        </div>
    </section>
    </main>

    <!-- Popup untuk melihat foto buket dalam ukuran besar -->
    <div class="modal fade" id="modalFoto" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title h5" id="judulModal"></h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <img src="" id="gambarModal" class="img-fluid rounded mb-3" alt="">
                    <p id="deskripsiModal" class="mb-0"></p>
                </div>
            </div>
        </div>
    </div>


<?php require 'partials/footer.php'; ?>
