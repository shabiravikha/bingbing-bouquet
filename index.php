<?php
// Menampilkan jumlah produk untuk mengecek koneksi database
require_once 'config/koneksi.php';

$hasil = mysqli_query($koneksi, 'SELECT COUNT(*) AS total FROM produk');
$data  = mysqli_fetch_assoc($hasil);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bing Bing Bouquet</title>
</head>
<body>
    <h1>Bing Bing Bouquet</h1>
    <p>Koneksi database berhasil. Jumlah produk: <?= (int) $data['total'] ?></p>
</body>
</html>
