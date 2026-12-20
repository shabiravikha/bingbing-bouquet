<?php
require_once '../config/fungsi.php';

// Status hanya boleh diubah lewat form (POST)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Metode tidak diizinkan.');
}

$id = (int) ($_POST['id_pesanan'] ?? 0);
$status = $_POST['status'] ?? '';

if (!in_array($status, DAFTAR_STATUS, true)) {
    header('Location: pesanan.php?pesan=gagal');
    exit;
}

$stmt = mysqli_prepare($koneksi, 'UPDATE pesanan SET status = ? WHERE id_pesanan = ?');
mysqli_stmt_bind_param($stmt, 'si', $status, $id);
mysqli_stmt_execute($stmt);

// Kalau tidak ada baris yang cocok, cek apakah pesanannya memang ada
if (mysqli_stmt_affected_rows($stmt) === 0) {
    $cek = mysqli_prepare($koneksi, 'SELECT id_pesanan FROM pesanan WHERE id_pesanan = ?');
    mysqli_stmt_bind_param($cek, 'i', $id);
    mysqli_stmt_execute($cek);

    if (!mysqli_fetch_assoc(mysqli_stmt_get_result($cek))) {
        header('Location: pesanan.php?pesan=gagal');
        exit;
    }
}

header('Location: pesanan.php?pesan=status');
exit;
