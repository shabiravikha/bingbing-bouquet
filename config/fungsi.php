<?php
require_once __DIR__ . '/koneksi.php';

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

// ---------------------------------------------------------
// Fungsi untuk pemesanan
// ---------------------------------------------------------

const DAFTAR_STATUS = ['Diproses', 'Dikirim', 'Selesai'];

// Nomor WhatsApp toko untuk konfirmasi pesanan (format 62, tanpa tanda +)
const NOMOR_WA_TOKO = '628112790567';

// Menampilkan angka dalam format rupiah, contoh: Rp150.000
function rupiah($angka)
{
    return 'Rp' . number_format((int) $angka, 0, ',', '.');
}

// Menampilkan tanggal dalam bahasa Indonesia, contoh: 24 Desember 2026
function tanggalIndonesia($tanggal)
{
    $bulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli',
              'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $waktu = strtotime($tanggal);

    return date('j', $waktu) . ' ' . $bulan[(int) date('n', $waktu)] . ' ' . date('Y', $waktu);
}

// Membersihkan dan memeriksa isi form pemesanan
function validasiPesanan(array $input)
{
    $data = [
        'nama_pemesan'        => trim($input['nama_pemesan'] ?? ''),
        'no_wa'               => preg_replace('/[\s\-]/', '', $input['no_wa'] ?? ''),
        'tanggal_kirim'       => $input['tanggal_kirim'] ?? '',
        'jenis_bunga_pesanan' => $input['jenis_bunga_pesanan'] ?? '',
        'acara_pesanan'       => $input['acara_pesanan'] ?? '',
        'ucapan_kartu'        => trim($input['ucapan_kartu'] ?? ''),
        'catatan'             => trim($input['catatan'] ?? ''),
    ];
    $errors = [];

    if ($data['nama_pemesan'] === '') {
        $errors[] = 'Nama pemesan wajib diisi.';
    } elseif (mb_strlen($data['nama_pemesan']) > 80) {
        $errors[] = 'Nama pemesan maksimal 80 karakter.';
    }

    // Nomor WA harus diawali 08 atau 628 dan berisi 10-15 angka
    if (!preg_match('/^(08|628)[0-9]{8,13}$/', $data['no_wa'])) {
        $errors[] = 'Nomor WhatsApp tidak valid. Contoh: 081234567890.';
    }

    // Tanggal kirim paling cepat besok dan paling lama 60 hari lagi
    $tanggal = DateTime::createFromFormat('!Y-m-d', $data['tanggal_kirim']);
    $besok = new DateTime('tomorrow');
    $batas = (new DateTime('today'))->modify('+60 days');

    if (!$tanggal || $tanggal->format('Y-m-d') !== $data['tanggal_kirim']) {
        $errors[] = 'Tanggal kirim wajib diisi.';
    } elseif ($tanggal < $besok || $tanggal > $batas) {
        $errors[] = 'Tanggal kirim paling cepat besok dan paling lama 60 hari dari hari ini.';
    }

    if (!in_array($data['jenis_bunga_pesanan'], DAFTAR_JENIS, true)) {
        $errors[] = 'Pilih jenis bunga yang tersedia.';
    }

    if (!in_array($data['acara_pesanan'], DAFTAR_ACARA, true)) {
        $errors[] = 'Pilih acara yang tersedia.';
    }

    if (mb_strlen($data['ucapan_kartu']) > 200) {
        $errors[] = 'Ucapan kartu maksimal 200 karakter.';
    }

    if (mb_strlen($data['catatan']) > 500) {
        $errors[] = 'Catatan maksimal 500 karakter.';
    }

    return [$data, $errors];
}
