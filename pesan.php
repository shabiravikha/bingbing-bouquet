<?php
require_once 'config/fungsi.php';
session_start();

$id = (int) ($_GET['id'] ?? 0);
$produk = ambilProduk($koneksi, $id);

// Kembali ke katalog kalau buket tidak ditemukan
if (!$produk) {
    header('Location: index.php#katalog');
    exit;
}

// Jenis bunga dan acara awalnya mengikuti buket yang dipilih, tapi boleh diganti pembeli
$data = [
    'nama_pemesan'        => '',
    'no_wa'               => '',
    'tanggal_kirim'       => '',
    'jenis_bunga_pesanan' => $produk['jenis_bunga'],
    'acara_pesanan'       => $produk['kategori_acara'],
    'ucapan_kartu'        => '',
    'catatan'             => '',
];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$data, $errors] = validasiPesanan($_POST);

    if (!$errors) {
        $stmt = mysqli_prepare(
            $koneksi,
            'INSERT INTO pesanan (id_produk, nama_pemesan, no_wa, tanggal_kirim, ucapan_kartu, jenis_bunga_pesanan, acara_pesanan, catatan)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );
        mysqli_stmt_bind_param(
            $stmt,
            'isssssss',
            $id,
            $data['nama_pemesan'],
            $data['no_wa'],
            $data['tanggal_kirim'],
            $data['ucapan_kartu'],
            $data['jenis_bunga_pesanan'],
            $data['acara_pesanan'],
            $data['catatan']
        );
        mysqli_stmt_execute($stmt);

        // Nomor pesanan disimpan di session supaya hanya pemesan yang bisa melihat ringkasannya
        $_SESSION['pesanan_terakhir'] = mysqli_insert_id($koneksi);

        header('Location: pesan_sukses.php');
        exit;
    }
}

$besok = date('Y-m-d', strtotime('+1 day'));
$batasTanggal = date('Y-m-d', strtotime('+60 days'));

$judulHalaman = 'Pesan ' . $produk['nama_buket'];
require 'partials/header.php';
?>

    <main class="flex-grow-1 container my-5">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php#katalog">Katalog</a></li>
                <li class="breadcrumb-item active">Form Pemesanan</li>
            </ol>
        </nav>

        <div class="row g-4">
            <aside class="col-lg-4">
                <div class="card border-0 shadow-sm ringkasan-buket">
                    <img src="assets/img/produk/<?= e($produk['gambar']) ?>" class="card-img-top"
                         alt="<?= e($produk['nama_buket']) ?>"
                         onerror="this.onerror=null; this.src='assets/img/placeholder.svg'">
                    <div class="card-body">
                        <p class="small text-muted mb-1">Buket acuan</p>
                        <h1 class="h4 judul-bagian mb-2"><?= e($produk['nama_buket']) ?></h1>
                        <div class="mb-2">
                            <span class="badge badge-jenis"><?= e($produk['jenis_bunga']) ?></span>
                            <span class="badge text-bg-light"><?= e($produk['kategori_acara']) ?></span>
                        </div>
                        <p class="harga mb-2"><?= rupiah($produk['harga']) ?></p>
                        <p class="small mb-0"><?= e($produk['deskripsi']) ?></p>
                    </div>
                </div>
            </aside>

            <section class="col-lg-8">
                <h2 class="h3 judul-bagian mb-3">Form Pemesanan</h2>

                <?php if ($errors): ?>
                    <div class="alert alert-danger">
                        <strong>Periksa lagi isian form:</strong>
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?= e($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="post" class="kotak-admin" id="formPesanan"
                      data-jenis-asli="<?= e($produk['jenis_bunga']) ?>"
                      data-acara-asli="<?= e($produk['kategori_acara']) ?>" novalidate>

                    <h3 class="h6 fw-bold text-uppercase text-muted mb-3">Data Pemesan</h3>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="nama_pemesan" class="form-label">Nama Lengkap</label>
                            <input type="text" id="nama_pemesan" name="nama_pemesan" class="form-control"
                                   maxlength="80" required value="<?= e($data['nama_pemesan']) ?>">
                        </div>
                        <div class="col-md-6">
                            <label for="no_wa" class="form-label">Nomor WhatsApp</label>
                            <input type="tel" id="no_wa" name="no_wa" class="form-control"
                                   placeholder="081234567890" maxlength="20" required value="<?= e($data['no_wa']) ?>">
                        </div>
                        <div class="col-md-6">
                            <label for="tanggal_kirim" class="form-label">Tanggal Kirim</label>
                            <input type="date" id="tanggal_kirim" name="tanggal_kirim" class="form-control"
                                   min="<?= $besok ?>" max="<?= $batasTanggal ?>" required value="<?= e($data['tanggal_kirim']) ?>">
                            <div class="form-text">Paling cepat besok. Bunga asli dirangkai mendekati tanggal kirim supaya tetap segar.</div>
                        </div>
                    </div>

                    <h3 class="h6 fw-bold text-uppercase text-muted mb-3">Detail Buket</h3>
                    <div class="row g-3 mb-2">
                        <div class="col-md-6">
                            <label for="jenis_bunga_pesanan" class="form-label">Jenis Bunga</label>
                            <select id="jenis_bunga_pesanan" name="jenis_bunga_pesanan" class="form-select" required>
                                <?php foreach (DAFTAR_JENIS as $jenis): ?>
                                    <option value="<?= e($jenis) ?>" <?= $data['jenis_bunga_pesanan'] === $jenis ? 'selected' : '' ?>>
                                        <?= e($jenis) ?><?= $jenis === $produk['jenis_bunga'] ? ' (sesuai katalog)' : '' ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="acara_pesanan" class="form-label">Untuk Acara</label>
                            <select id="acara_pesanan" name="acara_pesanan" class="form-select" required>
                                <?php foreach (DAFTAR_ACARA as $acara): ?>
                                    <option value="<?= e($acara) ?>" <?= $data['acara_pesanan'] === $acara ? 'selected' : '' ?>>
                                        <?= e($acara) ?><?= $acara === $produk['kategori_acara'] ? ' (sesuai katalog)' : '' ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div id="infoCustom" class="alert alert-custom small d-none">
                        <i class="bi bi-stars"></i> Kamu memesan versi <strong>custom</strong> dari buket ini.
                        Harga akhir akan dikonfirmasi admin lewat WhatsApp.
                    </div>

                    <div class="row g-3 mt-1 mb-4">
                        <div class="col-12">
                            <label for="ucapan_kartu" class="form-label">Ucapan di Kartu <span class="text-muted">(opsional)</span></label>
                            <textarea id="ucapan_kartu" name="ucapan_kartu" class="form-control" rows="2"
                                      maxlength="200" placeholder="Selamat wisuda, semoga sukses selalu!"><?= e($data['ucapan_kartu']) ?></textarea>
                            <div class="form-text"><span id="jumlahUcapan">0</span>/200 karakter</div>
                        </div>
                        <div class="col-12">
                            <label for="catatan" class="form-label">Catatan / Request Tambahan <span class="text-muted">(opsional)</span></label>
                            <textarea id="catatan" name="catatan" class="form-control" rows="3" maxlength="500"
                                      placeholder="Contoh: wrapping warna biru, ukuran lebih besar"><?= e($data['catatan']) ?></textarea>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="index.php#katalog" class="btn btn-outline-secondary">Kembali</a>
                        <button type="submit" class="btn btn-pink">
                            <i class="bi bi-send-check"></i> Kirim Pesanan
                        </button>
                    </div>
                </form>
            </section>
        </div>
    </main>

<?php require 'partials/footer.php'; ?>
