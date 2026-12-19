<?php
/**
 * File koneksi ke database MySQL (XAMPP).
 * Dipanggil di setiap halaman yang butuh data dengan:
 * require_once 'config/koneksi.php';
 */

$host     = 'localhost';
$user     = 'root';        // default user XAMPP
$password = '';            // default XAMPP tanpa password
$database = 'db_bingbing_bouquet';

$koneksi = mysqli_connect($host, $user, $password, $database);

// Hentikan program kalau koneksi gagal
if (!$koneksi) {
    die('Koneksi database gagal: ' . mysqli_connect_error());
}

// Supaya huruf dan simbol tersimpan dengan benar
mysqli_set_charset($koneksi, 'utf8mb4');
