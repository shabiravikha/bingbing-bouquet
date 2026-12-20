# Bing Bing Bouquet

Website Pemesanan Buket Bunga Online — Proyek UAS Pemrograman Web Dasar

Nama: Shabira Vikha Setyanto
NIM: A12.2025.07420
Kelas: A12.6301

## Deskripsi
Bing Bing Bouquet adalah website pemesanan buket bunga online. Pengunjung dapat melihat katalog buket (bunga asli, rajut, dan artificial), memfilter berdasarkan jenis bunga dan kategori acara, lalu memesan lewat form. Admin dapat mengelola produk dan pesanan.

## Fitur
- [x] Katalog buket dalam bentuk grid
- [x] Filter jenis bunga dan kategori acara, pencarian (JavaScript)
- [x] Popup foto buket (JavaScript)
- [x] Form pemesanan dengan request custom jenis bunga dan acara (PHP + validasi dan sanitasi)
- [x] Admin: tambah, edit, hapus produk (dengan upload foto)
- [x] Admin: lihat pesanan, filter status, ubah status, hapus pesanan

## Struktur Folder
```
bingbing-bouquet/
├── admin/          Halaman admin (kelola produk dan pesanan)
├── assets/         CSS, JavaScript, dan gambar
├── config/         Koneksi database dan fungsi bersama
├── partials/       Header dan footer halaman pengunjung
├── index.php       Katalog buket
├── pesan.php       Form pemesanan
├── pesan_sukses.php Ringkasan pesanan setelah dikirim
└── database.sql    Struktur tabel dan data contoh
```

## Teknologi
HTML, CSS, JavaScript, PHP, MySQL, Bootstrap 5.3, XAMPP, Git & GitHub

## Cara Menjalankan
1. Salin folder `bingbing-bouquet` ke `C:\xampp\htdocs\pwebdasar\`
2. Jalankan Apache dan MySQL di XAMPP Control Panel
3. Buka `http://localhost/phpmyadmin`, tab **Import**, pilih `database.sql`, klik **Go**
4. Buka `http://localhost/pwebdasar/bingbing-bouquet/`

## Sumber Gambar
Foto buket diambil dari situs gambar bebas lisensi (Unsplash/Pexels) dan hanya digunakan sebagai data contoh.
Video latar halaman utama diambil dari Pinterest dan hanya digunakan sebagai contoh untuk keperluan tugas.
