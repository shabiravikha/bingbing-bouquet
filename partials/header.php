<?php
// Bagian atas halaman pengunjung, dipakai bersama oleh index.php dan halaman pemesanan
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($judulHalaman ?? 'Pemesanan Buket Bunga Online') ?> | Bing Bing Bouquet</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/style.css?v=<?= filemtime('assets/css/style.css') ?>" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">

    <header class="sticky-top">
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
            <div class="container">
                <a class="navbar-brand fw-bold" href="index.php">
                    <i class="bi bi-flower1"></i> Bing Bing Bouquet
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuUtama">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="menuUtama">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item"><a class="nav-link" href="index.php#katalog">Katalog</a></li>
                        <li class="nav-item"><a class="nav-link" href="index.php#keunggulan">Keunggulan</a></li>
                        <li class="nav-item"><a class="nav-link" href="index.php#cara-pesan">Cara Memesan</a></li>
                        <li class="nav-item"><a class="nav-link" href="admin/index.php">Admin</a></li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>
