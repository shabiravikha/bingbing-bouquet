-- =========================================================
-- Database Bing Bing Bouquet
-- Website Pemesanan Buket Bunga Online
-- Cara pakai: buka phpMyAdmin > tab Import > pilih file ini > Go
-- =========================================================

CREATE DATABASE IF NOT EXISTS db_bingbing_bouquet
  CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

USE db_bingbing_bouquet;

-- ---------------------------------------------------------
-- Tabel produk: menyimpan data buket yang tampil di katalog
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS produk (
  id_produk      INT AUTO_INCREMENT PRIMARY KEY,
  nama_buket     VARCHAR(100) NOT NULL,
  jenis_bunga    ENUM('Asli', 'Rajut', 'Artificial') NOT NULL,
  kategori_acara ENUM('Wisuda', 'Ulang Tahun', 'Anniversary', 'Hadiah') NOT NULL,
  harga          INT NOT NULL,
  deskripsi      TEXT,
  gambar         VARCHAR(255) NOT NULL,
  dibuat_pada    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ---------------------------------------------------------
-- Tabel pesanan: menyimpan pesanan dari form pemesanan
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS pesanan (
  id_pesanan     INT AUTO_INCREMENT PRIMARY KEY,
  id_produk      INT NOT NULL,
  nama_pemesan   VARCHAR(80) NOT NULL,
  no_wa          VARCHAR(20) NOT NULL,
  tanggal_kirim  DATE NOT NULL,
  ucapan_kartu   VARCHAR(200),
  jenis_bunga_pesanan ENUM('Asli', 'Rajut', 'Artificial') NOT NULL,
  acara_pesanan  ENUM('Wisuda', 'Ulang Tahun', 'Anniversary', 'Hadiah') NOT NULL,
  catatan        TEXT,
  status         ENUM('Diproses', 'Dikirim', 'Selesai') DEFAULT 'Diproses',
  dibuat_pada    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_produk) REFERENCES produk(id_produk) ON DELETE CASCADE
);

-- ---------------------------------------------------------
-- Data contoh, file gambar ada di assets/img/produk/
-- ---------------------------------------------------------
INSERT INTO produk (nama_buket, jenis_bunga, kategori_acara, harga, deskripsi, gambar) VALUES
('Pink Rose Graduation', 'Asli', 'Wisuda', 150000, 'Buket mawar pink segar dengan baby breath, cocok untuk hadiah wisuda.', 'pink-rose-graduation.jpg'),
('Sunflower Crochet', 'Rajut', 'Wisuda', 120000, 'Buket bunga matahari rajut, tahan lama dan tidak layu.', 'sunflower-crochet.jpg'),
('Lavender Dream', 'Artificial', 'Ulang Tahun', 95000, 'Buket lavender artificial dengan wrapping ungu pastel.', 'lavender-dream.jpg'),
('Red Tulip Love', 'Asli', 'Anniversary', 175000, 'Buket tulip merah segar untuk momen spesial.', 'red-tulip-love.jpg'),
('Mini Daisy Crochet', 'Rajut', 'Hadiah', 65000, 'Buket mini bunga daisy rajut, pas untuk hadiah kecil.', 'mini-daisy-crochet.jpg');
