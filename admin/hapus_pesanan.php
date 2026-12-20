<?php
require_once '../config/fungsi.php';

// Hapus hanya boleh lewat tombol form (POST), bukan dengan membuka link
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Metode tidak diizinkan.');
}

$id = (int) ($_POST['id_pesanan'] ?? 0);

$stmt = mysqli_prepare($koneksi, 'DELETE FROM pesanan WHERE id_pesanan = ?');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);

$pesan = mysqli_stmt_affected_rows($stmt) > 0 ? 'hapus' : 'gagal';

header('Location: pesanan.php?pesan=' . $pesan);
exit;
