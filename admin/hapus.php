<?php
require_once 'fungsi.php';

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

$stmt = mysqli_prepare($koneksi, 'DELETE FROM produk WHERE id_produk = ?');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);

hapusFileGambar($produk['gambar']);

header('Location: index.php?pesan=hapus');
exit;
