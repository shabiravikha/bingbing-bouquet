<?php
require_once 'config/fungsi.php';
session_start();

$idPesanan = (int) ($_SESSION['pesanan_terakhir'] ?? 0);

// Halaman ini hanya bisa dibuka setelah mengirim pesanan
if ($idPesanan === 0) {
    header('Location: index.php');
    exit;
}

$stmt = mysqli_prepare(
    $koneksi,
    'SELECT pesanan.*, produk.nama_buket, produk.harga
     FROM pesanan JOIN produk ON produk.id_produk = pesanan.id_produk
     WHERE pesanan.id_pesanan = ?'
);
mysqli_stmt_bind_param($stmt, 'i', $idPesanan);
mysqli_stmt_execute($stmt);
$pesanan = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$pesanan) {
    unset($_SESSION['pesanan_terakhir']);
    header('Location: index.php');
    exit;
}

$kodePesanan = 'BB-' . str_pad($pesanan['id_pesanan'], 4, '0', STR_PAD_LEFT);

// Pesan WhatsApp otomatis untuk konfirmasi ke toko
$teksWa = "Halo Bing Bing Bouquet, saya ingin konfirmasi pesanan {$kodePesanan}.\n"
    . "Nama: {$pesanan['nama_pemesan']}\n"
    . "Buket: {$pesanan['nama_buket']} ({$pesanan['jenis_bunga_pesanan']}, {$pesanan['acara_pesanan']})\n"
    . 'Tanggal kirim: ' . tanggalIndonesia($pesanan['tanggal_kirim']);
$linkWa = 'https://wa.me/' . NOMOR_WA_TOKO . '?text=' . rawurlencode($teksWa);

$judulHalaman = 'Pesanan Berhasil';
require 'partials/header.php';
?>

    <main class="flex-grow-1 container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="kotak-admin text-center">
                    <i class="bi bi-check-circle-fill ikon-sukses"></i>
                    <h1 class="h3 judul-bagian mt-3">Pesanan Berhasil Dikirim!</h1>
                    <p class="mb-1">Terima kasih, <?= e($pesanan['nama_pemesan']) ?>. Kode pesananmu:</p>
                    <p class="kode-pesanan"><?= e($kodePesanan) ?></p>

                    <table class="table text-start small mt-3">
                        <tr><th class="w-40">Buket acuan</th><td><?= e($pesanan['nama_buket']) ?></td></tr>
                        <tr><th>Jenis bunga</th><td><?= e($pesanan['jenis_bunga_pesanan']) ?></td></tr>
                        <tr><th>Untuk acara</th><td><?= e($pesanan['acara_pesanan']) ?></td></tr>
                        <tr><th>Tanggal kirim</th><td><?= tanggalIndonesia($pesanan['tanggal_kirim']) ?></td></tr>
                        <tr><th>Nomor WhatsApp</th><td><?= e($pesanan['no_wa']) ?></td></tr>
                        <?php if ($pesanan['ucapan_kartu'] !== ''): ?>
                            <tr><th>Ucapan kartu</th><td><?= nl2br(e($pesanan['ucapan_kartu'])) ?></td></tr>
                        <?php endif; ?>
                        <?php if ($pesanan['catatan'] !== ''): ?>
                            <tr><th>Catatan</th><td><?= nl2br(e($pesanan['catatan'])) ?></td></tr>
                        <?php endif; ?>
                        <tr><th>Harga katalog</th><td><?= rupiah($pesanan['harga']) ?></td></tr>
                        <tr><th>Status</th><td><span class="badge text-bg-warning"><?= e($pesanan['status']) ?></span></td></tr>
                    </table>

                    <p class="small text-muted">Admin akan menghubungimu untuk konfirmasi harga akhir dan pengiriman.</p>

                    <div class="d-flex flex-wrap justify-content-center gap-2">
                        <a href="<?= e($linkWa) ?>" target="_blank" class="btn btn-success">
                            <i class="bi bi-whatsapp"></i> Konfirmasi via WhatsApp
                        </a>
                        <a href="index.php#katalog" class="btn btn-outline-secondary">Kembali ke Katalog</a>
                    </div>
                </div>
            </div>
        </div>
    </main>

<?php require 'partials/footer.php'; ?>
