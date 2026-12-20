<?php
require_once '../config/fungsi.php';

$data = [
    'nama_buket'     => '',
    'jenis_bunga'    => '',
    'kategori_acara' => '',
    'harga'          => '',
    'deskripsi'      => '',
];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$data, $errors] = validasiProduk($_POST);

    // Foto baru diunggah setelah data lain lolos validasi
    if (!$errors) {
        [$namaGambar, $errorGambar] = unggahGambar($_FILES['gambar'] ?? ['error' => UPLOAD_ERR_NO_FILE], $data['nama_buket'], true);

        if ($errorGambar) {
            $errors[] = $errorGambar;
        }
    }

    if (!$errors) {
        $harga = (int) $data['harga'];
        $stmt = mysqli_prepare(
            $koneksi,
            'INSERT INTO produk (nama_buket, jenis_bunga, kategori_acara, harga, deskripsi, gambar) VALUES (?, ?, ?, ?, ?, ?)'
        );
        mysqli_stmt_bind_param(
            $stmt,
            'sssiss',
            $data['nama_buket'],
            $data['jenis_bunga'],
            $data['kategori_acara'],
            $harga,
            $data['deskripsi'],
            $namaGambar
        );
        mysqli_stmt_execute($stmt);

        header('Location: index.php?pesan=tambah');
        exit;
    }
}

$modeEdit = false;
$judulHalaman = 'Tambah Produk';
$menuAktif = 'produk';
require 'layout_atas.php';
?>

        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Kelola Produk</a></li>
                <li class="breadcrumb-item active">Tambah Produk</li>
            </ol>
        </nav>
        <h1 class="h3 judul-bagian mb-4">Tambah Produk</h1>

<?php require 'form_produk.php'; ?>

<?php require 'layout_bawah.php'; ?>
