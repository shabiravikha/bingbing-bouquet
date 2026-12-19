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
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>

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
                        <li class="nav-item"><a class="nav-link active" href="index.php">Katalog</a></li>
                        <li class="nav-item"><a class="nav-link" href="admin/index.php">Admin</a></li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <section class="hero text-center">
        <div class="container">
            <h1 class="fw-bold">Buket Bunga untuk Setiap Momen</h1>
            <p class="lead mb-0">Bunga asli, rajut, dan artificial untuk wisuda, ulang tahun, anniversary, dan hadiah.</p>
        </div>
    </section>

    <main class="container my-5">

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
                                 onerror="this.src='https://placehold.co/600x450/f8d7e3/8a3b5c?text=Bing+Bing+Bouquet'">
                            <div class="card-body d-flex flex-column">
                                <div class="mb-2">
                                    <span class="badge badge-jenis"><?= htmlspecialchars($item['jenis_bunga']) ?></span>
                                    <span class="badge text-bg-light"><?= htmlspecialchars($item['kategori_acara']) ?></span>
                                </div>
                                <h2 class="h5 card-title"><?= htmlspecialchars($item['nama_buket']) ?></h2>
                                <p class="harga mb-3">Rp<?= number_format($item['harga'], 0, ',', '.') ?></p>
                                <a href="pesan.php?id=<?= (int) $item['id_produk'] ?>" class="btn btn-pink mt-auto">
                                    <i class="bi bi-bag-heart"></i> Pesan Sekarang
                                </a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <p id="pesanKosong" class="text-center text-muted mt-4 d-none">Buket yang kamu cari tidak ditemukan.</p>
        </section>
    </main>

    <!-- Popup untuk melihat foto buket dalam ukuran besar -->
    <div class="modal fade" id="modalFoto" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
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

    <footer class="text-center py-4">
        <small>&copy; 2026 Bing Bing Bouquet</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/script.js"></script>
</body>
</html>