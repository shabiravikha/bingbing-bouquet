<?php
require_once 'config/koneksi.php';

// Mengambil semua produk, yang terbaru tampil paling atas
$query  = 'SELECT * FROM produk ORDER BY id_produk DESC';
$hasil  = mysqli_query($koneksi, $query);
$produk = mysqli_fetch_all($hasil, MYSQLI_ASSOC);

// Daftar pilihan filter, sama dengan isi ENUM di database
$daftarJenis = ['Asli', 'Rajut', 'Artificial'];
$daftarAcara = ['Wisuda', 'Ulang Tahun', 'Anniversary', 'Hadiah'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bing Bing Bouquet | Pemesanan Buket Bunga Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/style.css?v=<?= filemtime('assets/css/style.css') ?>" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">

    <header class="sticky-top">
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
            <div class="container">
                <a class="navbar-brand fw-bold" href="index.php">
                    <i class="bi bi-flower1"></i> Bing Bing Bouquet
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuUtama">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="menuUtama">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item"><a class="nav-link active" href="#katalog">Katalog</a></li>
                        <li class="nav-item"><a class="nav-link" href="#keunggulan">Keunggulan</a></li>
                        <li class="nav-item"><a class="nav-link" href="#cara-pesan">Cara Memesan</a></li>
                        <li class="nav-item"><a class="nav-link" href="admin/index.php">Admin</a></li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <section class="hero text-center">
        <div class="container">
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
                        <?php foreach ($daftarJenis as $jenis): ?>
                            <option value="<?= $jenis ?>"><?= $jenis ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="filterAcara" class="form-label">Kategori Acara</label>
                    <select id="filterAcara" class="form-select">
                        <option value="">Semua Acara</option>
                        <?php foreach ($daftarAcara as $acara): ?>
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
                        <li><i class="bi bi-whatsapp"></i> 0812-0000-0000</li>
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
