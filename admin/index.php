<?php
require_once '../config/fungsi.php';

$hasil = mysqli_query($koneksi, 'SELECT * FROM produk ORDER BY id_produk DESC');
$produk = mysqli_fetch_all($hasil, MYSQLI_ASSOC);

// Pesan berhasil setelah tambah, edit, atau hapus produk
$daftarPesan = [
    'tambah' => 'Produk baru berhasil ditambahkan.',
    'edit'   => 'Perubahan produk berhasil disimpan.',
    'hapus'  => 'Produk berhasil dihapus.',
    'gagal'  => 'Produk tidak ditemukan.',
    'terpakai' => 'Produk tidak bisa dihapus karena masih memiliki pesanan. Hapus pesanannya dulu di menu Kelola Pesanan.',
];
$pesan = $daftarPesan[$_GET['pesan'] ?? ''] ?? null;

$judulHalaman = 'Kelola Produk';
$menuAktif = 'produk';
require 'layout_atas.php';
?>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <div>
                <h1 class="h3 judul-bagian mb-1">Kelola Produk</h1>
                <p class="text-muted mb-0">Total <?= count($produk) ?> buket di katalog.</p>
            </div>
            <a href="tambah.php" class="btn btn-pink">
                <i class="bi bi-plus-circle"></i> Tambah Produk
            </a>
        </div>

        <?php if ($pesan): ?>
            <div class="alert <?= in_array($_GET['pesan'] ?? '', ['gagal', 'terpakai'], true) ? 'alert-danger' : 'alert-success' ?> alert-dismissible fade show">
                <?= e($pesan) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <section class="kotak-admin">
            <?php if (count($produk) === 0): ?>
                <div class="pesan-kosong text-center">
                    <i class="bi bi-flower2"></i>
                    <p class="mb-0">Belum ada produk. Klik "Tambah Produk" untuk memulai.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Foto</th>
                                <th>Nama Buket</th>
                                <th>Jenis</th>
                                <th>Acara</th>
                                <th class="text-end">Harga</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($produk as $item): ?>
                                <tr>
                                    <td>
                                        <img src="../assets/img/produk/<?= e($item['gambar']) ?>"
                                             alt="<?= e($item['nama_buket']) ?>" class="foto-tabel"
                                             onerror="this.onerror=null; this.src='../assets/img/placeholder.svg'">
                                    </td>
                                    <td class="fw-semibold"><?= e($item['nama_buket']) ?></td>
                                    <td><span class="badge badge-jenis"><?= e($item['jenis_bunga']) ?></span></td>
                                    <td><?= e($item['kategori_acara']) ?></td>
                                    <td class="text-end">Rp<?= number_format($item['harga'], 0, ',', '.') ?></td>
                                    <td class="text-center text-nowrap">
                                        <a href="edit.php?id=<?= (int) $item['id_produk'] ?>" class="btn btn-sm btn-outline-secondary">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>
                                        <form action="hapus.php" method="post" class="d-inline form-hapus"
                                              data-nama="<?= e($item['nama_buket']) ?>">
                                            <input type="hidden" name="id_produk" value="<?= (int) $item['id_produk'] ?>">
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
