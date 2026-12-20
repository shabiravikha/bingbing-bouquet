<?php
// Form produk yang dipakai bersama oleh halaman tambah dan edit.
// Variabel yang dibutuhkan: $data, $errors, $modeEdit, dan $gambarLama (khusus edit).
?>
        <?php if ($errors): ?>
            <div class="alert alert-danger">
                <strong>Periksa lagi isian form:</strong>
                <ul class="mb-0">
                    <?php foreach ($errors as $error): ?>
                        <li><?= e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data" class="kotak-admin" novalidate>
            <div class="row g-4">
                <div class="col-lg-7">
                    <div class="mb-3">
                        <label for="nama_buket" class="form-label">Nama Buket</label>
                        <input type="text" id="nama_buket" name="nama_buket" class="form-control"
                               maxlength="100" required value="<?= e($data['nama_buket']) ?>">
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <label for="jenis_bunga" class="form-label">Jenis Bunga</label>
                            <select id="jenis_bunga" name="jenis_bunga" class="form-select" required>
                                <option value="">Pilih jenis bunga</option>
                                <?php foreach (DAFTAR_JENIS as $jenis): ?>
                                    <option value="<?= e($jenis) ?>" <?= $data['jenis_bunga'] === $jenis ? 'selected' : '' ?>>
                                        <?= e($jenis) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label for="kategori_acara" class="form-label">Kategori Acara</label>
                            <select id="kategori_acara" name="kategori_acara" class="form-select" required>
                                <option value="">Pilih kategori acara</option>
                                <?php foreach (DAFTAR_ACARA as $acara): ?>
                                    <option value="<?= e($acara) ?>" <?= $data['kategori_acara'] === $acara ? 'selected' : '' ?>>
                                        <?= e($acara) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="harga" class="form-label">Harga</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" id="harga" name="harga" class="form-control"
                                   min="1000" step="500" required value="<?= e($data['harga']) ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea id="deskripsi" name="deskripsi" class="form-control" rows="4"
                                  maxlength="500"><?= e($data['deskripsi']) ?></textarea>
                        <div class="form-text"><span id="jumlahKarakter">0</span>/500 karakter</div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <label for="gambar" class="form-label">
                        Foto Buket <?= $modeEdit ? '(kosongkan kalau tidak diganti)' : '' ?>
                    </label>
                    <input type="file" id="gambar" name="gambar" class="form-control mb-2"
                           accept="image/jpeg,image/png,image/webp" <?= $modeEdit ? '' : 'required' ?>>
                    <div class="form-text mb-3">Format JPG, PNG, atau WEBP. Maksimal 2 MB.</div>

                    <div class="preview-gambar">
                        <img id="previewGambar"
                             src="<?= $modeEdit ? '../assets/img/produk/' . e($gambarLama) : '../assets/img/placeholder.svg' ?>"
                             alt="Preview foto buket"
                             onerror="this.onerror=null; this.src='../assets/img/placeholder.svg'">
                    </div>
                </div>
            </div>

            <hr class="my-4">

            <div class="d-flex justify-content-end gap-2">
                <a href="index.php" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-pink">
                    <i class="bi bi-check-circle"></i> <?= $modeEdit ? 'Simpan Perubahan' : 'Simpan Produk' ?>
                </button>
            </div>
        </form>
