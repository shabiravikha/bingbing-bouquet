<?php
require_once '../config/fungsi.php';

// Filter berdasarkan status, kosong berarti tampilkan semua
$filterStatus = $_GET['status'] ?? '';
if (!in_array($filterStatus, DAFTAR_STATUS, true)) {
    $filterStatus = '';
}

$sql = 'SELECT pesanan.*, produk.nama_buket, produk.jenis_bunga, produk.kategori_acara, produk.harga, produk.gambar
        FROM pesanan JOIN produk ON produk.id_produk = pesanan.id_produk';

if ($filterStatus !== '') {
    $stmt = mysqli_prepare($koneksi, $sql . ' WHERE pesanan.status = ? ORDER BY pesanan.tanggal_kirim ASC');
    mysqli_stmt_bind_param($stmt, 's', $filterStatus);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
} else {
    $hasil = mysqli_query($koneksi, $sql . ' ORDER BY pesanan.tanggal_kirim ASC');
}
$pesanan = mysqli_fetch_all($hasil, MYSQLI_ASSOC);

// Jumlah pesanan per status untuk kotak ringkasan
$jumlah = array_fill_keys(DAFTAR_STATUS, 0);
$hasilJumlah = mysqli_query($koneksi, 'SELECT status, COUNT(*) AS total FROM pesanan GROUP BY status');
while ($baris = mysqli_fetch_assoc($hasilJumlah)) {
    $jumlah[$baris['status']] = (int) $baris['total'];
}

$daftarPesan = [
    'status' => 'Status pesanan berhasil diperbarui.',
    'hapus'  => 'Pesanan berhasil dihapus.',
    'gagal'  => 'Pesanan tidak ditemukan.',
];
$pesan = $daftarPesan[$_GET['pesan'] ?? ''] ?? null;

// Warna badge untuk setiap status
$warnaStatus = [
    'Diproses' => 'text-bg-warning',
    'Dikirim'  => 'text-bg-info',
    'Selesai'  => 'text-bg-success',
];

$judulHalaman = 'Kelola Pesanan';
$menuAktif = 'pesanan';
require 'layout_atas.php';
?>

        <div class="mb-4">
            <h1 class="h3 judul-bagian mb-1">Kelola Pesanan</h1>
            <p class="text-muted mb-0">Pesanan diurutkan dari tanggal kirim terdekat.</p>
        </div>

        <?php if ($pesan): ?>
            <div class="alert <?= ($_GET['pesan'] ?? '') === 'gagal' ? 'alert-danger' : 'alert-success' ?> alert-dismissible fade show">
                <?= e($pesan) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3">
                <a href="pesanan.php" class="kotak-ringkasan <?= $filterStatus === '' ? 'aktif' : '' ?>">
                    <span class="angka"><?= array_sum($jumlah) ?></span>
                    <span>Semua Pesanan</span>
                </a>
            </div>
            <?php foreach (DAFTAR_STATUS as $status): ?>
                <div class="col-6 col-md-3">
                    <a href="pesanan.php?status=<?= e($status) ?>" class="kotak-ringkasan <?= $filterStatus === $status ? 'aktif' : '' ?>">
                        <span class="angka"><?= $jumlah[$status] ?></span>
                        <span><?= e($status) ?></span>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>

        <section class="kotak-admin">
            <?php if (count($pesanan) === 0): ?>
                <div class="pesan-kosong text-center">
                    <i class="bi bi-inbox"></i>
                    <p class="mb-0">Belum ada pesanan<?= $filterStatus !== '' ? ' dengan status ' . e($filterStatus) : '' ?>.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table align-middle mb-0 tabel-pesanan">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Pemesan</th>
                                <th>Buket</th>
                                <th>Tanggal Kirim</th>
                                <th>Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pesanan as $item): ?>
                                <?php
                                $kode = 'BB-' . str_pad($item['id_pesanan'], 4, '0', STR_PAD_LEFT);
                                $custom = $item['jenis_bunga_pesanan'] !== $item['jenis_bunga']
                                    || $item['acara_pesanan'] !== $item['kategori_acara'];
                                $noWa = preg_replace('/^0/', '62', $item['no_wa']);
                                ?>
                                <tr>
                                    <td class="fw-semibold text-nowrap"><?= e($kode) ?></td>
                                    <td>
                                        <div class="fw-semibold"><?= e($item['nama_pemesan']) ?></div>
                                        <a href="https://wa.me/<?= e($noWa) ?>" target="_blank" class="small link-wa">
                                            <i class="bi bi-whatsapp"></i> <?= e($item['no_wa']) ?>
                                        </a>
                                    </td>
                                    <td>
                                        <div class="fw-semibold">
                                            <?= e($item['nama_buket']) ?>
                                            <?php if ($custom): ?>
                                                <span class="badge badge-custom">Custom</span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="small text-muted">
                                            <?= e($item['jenis_bunga_pesanan']) ?> &middot; <?= e($item['acara_pesanan']) ?>
                                            &middot; <?= rupiah($item['harga']) ?>
                                        </div>
                                        <?php if ($item['ucapan_kartu'] !== null && $item['ucapan_kartu'] !== ''): ?>
                                            <div class="small"><i class="bi bi-envelope-heart"></i> "<?= e($item['ucapan_kartu']) ?>"</div>
                                        <?php endif; ?>
                                        <?php if ($item['catatan'] !== null && $item['catatan'] !== ''): ?>
                                            <div class="small"><i class="bi bi-pencil-square"></i> <?= e($item['catatan']) ?></div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-nowrap"><?= tanggalIndonesia($item['tanggal_kirim']) ?></td>
                                    <td>
                                        <form action="ubah_status.php" method="post" class="form-status">
                                            <input type="hidden" name="id_pesanan" value="<?= (int) $item['id_pesanan'] ?>">
                                            <select name="status" class="form-select form-select-sm pilih-status" aria-label="Ubah status">
                                                <?php foreach (DAFTAR_STATUS as $status): ?>
                                                    <option value="<?= e($status) ?>" <?= $item['status'] === $status ? 'selected' : '' ?>>
                                                        <?= e($status) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </form>
                                        <span class="badge <?= $warnaStatus[$item['status']] ?? 'text-bg-secondary' ?> mt-1"><?= e($item['status']) ?></span>
                                    </td>
                                    <td class="text-center">
                                        <form action="hapus_pesanan.php" method="post" class="d-inline form-hapus"
                                              data-nama="pesanan <?= e($kode) ?>">
                                            <input type="hidden" name="id_pesanan" value="<?= (int) $item['id_pesanan'] ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>

<?php require 'layout_bawah.php'; ?>
