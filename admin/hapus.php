<?php
require_once '../config/fungsi.php';

// Hapus hanya boleh lewat tombol form (POST), bukan dengan membuka link
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Metode tidak diizinkan.');
}

$id = (int) ($_POST['id_produk'] ?? 0);
$produk = ambilProduk($koneksi, $id);

if (!$produk) {
    header('Location: index.php?pesan=gagal');
    exit;
}

// Produk yang masih punya pesanan tidak boleh dihapus supaya riwayat pesanan tidak hilang
$cek = mysqli_prepare($koneksi, 'SELECT COUNT(*) AS total FROM pesanan WHERE id_produk = ?');
mysqli_stmt_bind_param($cek, 'i', $id);
mysqli_stmt_execute($cek);
$jumlahPesanan = (int) mysqli_fetch_assoc(mysqli_stmt_get_result($cek))['total'];

if ($jumlahPesanan > 0) {
    header('Location: index.php?pesan=terpakai');
    exit;
}

$stmt = mysqli_prepare($koneksi, 'DELETE FROM produk WHERE id_produk = ?');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);

hapusFileGambar($produk['gambar']);

header('Location: index.php?pesan=hapus');
exit;
