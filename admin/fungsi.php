<?php
require_once __DIR__ . '/../config/koneksi.php';

// Pilihan yang sama dengan ENUM di tabel produk
const DAFTAR_JENIS = ['Asli', 'Rajut', 'Artificial'];
const DAFTAR_ACARA = ['Wisuda', 'Ulang Tahun', 'Anniversary', 'Hadiah'];

// Aturan upload foto produk
const FOLDER_GAMBAR = __DIR__ . '/../assets/img/produk/';
const UKURAN_MAKS_GAMBAR = 2 * 1024 * 1024; // 2 MB
const TIPE_GAMBAR = [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp',
];

// Menampilkan teks dengan aman di HTML
function e($teks)
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

// Mengambil satu produk berdasarkan id, hasilnya null kalau tidak ada
function ambilProduk($koneksi, $id)
{
    $stmt = mysqli_prepare($koneksi, 'SELECT * FROM produk WHERE id_produk = ?');
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);

    return mysqli_fetch_assoc($hasil) ?: null;
}

// Membersihkan dan memeriksa isi form produk
function validasiProduk(array $input)
{
    $data = [
        'nama_buket'     => trim($input['nama_buket'] ?? ''),
        'jenis_bunga'    => $input['jenis_bunga'] ?? '',
        'kategori_acara' => $input['kategori_acara'] ?? '',
        'harga'          => trim($input['harga'] ?? ''),
        'deskripsi'      => trim($input['deskripsi'] ?? ''),
    ];
    $errors = [];

    if ($data['nama_buket'] === '') {
        $errors[] = 'Nama buket wajib diisi.';
    } elseif (mb_strlen($data['nama_buket']) > 100) {
        $errors[] = 'Nama buket maksimal 100 karakter.';
    }

    if (!in_array($data['jenis_bunga'], DAFTAR_JENIS, true)) {
        $errors[] = 'Pilih jenis bunga yang tersedia.';
    }

    if (!in_array($data['kategori_acara'], DAFTAR_ACARA, true)) {
        $errors[] = 'Pilih kategori acara yang tersedia.';
    }

    if (!ctype_digit($data['harga']) || (int) $data['harga'] < 1000) {
        $errors[] = 'Harga harus berupa angka, minimal Rp1.000.';
    }

    if (mb_strlen($data['deskripsi']) > 500) {
        $errors[] = 'Deskripsi maksimal 500 karakter.';
    }

    return [$data, $errors];
}

// Membuat nama file dari nama buket, contoh: "Red Tulip Love" menjadi "red-tulip-love"
function buatSlug($teks)
{
    $slug = strtolower(trim($teks));
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);

    return trim($slug, '-') ?: 'buket';
}

// Memeriksa lalu menyimpan foto yang diunggah, hasilnya [nama file, pesan error]
function unggahGambar(array $file, $namaBuket, $wajib)
{
    if ($file['error'] === UPLOAD_ERR_NO_FILE) {
        return [null, $wajib ? 'Foto buket wajib diunggah.' : null];
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return [null, 'Foto gagal diunggah, coba lagi.'];
    }

    if ($file['size'] > UKURAN_MAKS_GAMBAR) {
        return [null, 'Ukuran foto maksimal 2 MB.'];
    }

    // Tipe file dicek dari isi file, bukan dari namanya
    $tipe = mime_content_type($file['tmp_name']);
    if (!isset(TIPE_GAMBAR[$tipe])) {
        return [null, 'Foto harus berformat JPG, PNG, atau WEBP.'];
    }

    $namaFile = buatSlug($namaBuket) . '-' . time() . '.' . TIPE_GAMBAR[$tipe];

    if (!move_uploaded_file($file['tmp_name'], FOLDER_GAMBAR . $namaFile)) {
        return [null, 'Foto gagal disimpan ke folder.'];
    }

    return [$namaFile, null];
}

// Menghapus file foto lama dari folder produk
function hapusFileGambar($namaFile)
{
    $path = FOLDER_GAMBAR . basename($namaFile);

    if ($namaFile !== '' && is_file($path)) {
        unlink($path);
    }
}
