<?php
require_once '../config/fungsi.php';

$id = (int) ($_GET['id'] ?? 0);
$produk = ambilProduk($koneksi, $id);

if (!$produk) {
    header('Location: index.php?pesan=gagal');
    exit;
}

$data = $produk;
$gambarLama = $produk['gambar'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$data, $errors] = validasiProduk($_POST);
    $namaGambar = $gambarLama;

    // Foto hanya diganti kalau admin mengunggah file baru
    if (!$errors) {
        [$gambarBaru, $errorGambar] = unggahGambar($_FILES['gambar'] ?? ['error' => UPLOAD_ERR_NO_FILE], $data['nama_buket'], false);

        if ($errorGambar) {
            $errors[] = $errorGambar;
        } elseif ($gambarBaru) {
            $namaGambar = $gambarBaru;
        }
    }

    if (!$errors) {
        $harga = (int) $data['harga'];
        $stmt = mysqli_prepare(
            $koneksi,
            'UPDATE produk SET nama_buket = ?, jenis_bunga = ?, kategori_acara = ?, harga = ?, deskripsi = ?, gambar = ? WHERE id_produk = ?'
        );
        mysqli_stmt_bind_param(
            $stmt,
            'sssissi',
            $data['nama_buket'],
            $data['jenis_bunga'],
            $data['kategori_acara'],
            $harga,
            $data['deskripsi'],
            $namaGambar,
            $id
        );
        mysqli_stmt_execute($stmt);

        // Foto lama dihapus dari folder setelah foto baru tersimpan
        if ($namaGambar !== $gambarLama) {
            hapusFileGambar($gambarLama);
        }

        header('Location: index.php?pesan=edit');
        exit;
    }
}

$modeEdit = true;
$judulHalaman = 'Edit Produk';
$menuAktif = 'produk';
require 'layout_atas.php';
?>

        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Kelola Produk</a></li>
                <li class="breadcrumb-item active">Edit Produk</li>
            </ol>
        </nav>
        <h1 class="h3 judul-bagian mb-4">Edit Produk: <?= e($produk['nama_buket']) ?></h1>

<?php require 'form_produk.php'; ?>

<?php require 'layout_bawah.php'; ?>
