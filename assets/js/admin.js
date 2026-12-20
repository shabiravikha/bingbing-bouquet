// Konfirmasi sebelum produk dihapus
document.querySelectorAll('.form-hapus').forEach(function (form) {
    form.addEventListener('submit', function (event) {
        const yakin = confirm('Yakin ingin menghapus "' + form.dataset.nama + '"? Data yang dihapus tidak bisa dikembalikan.');

        if (!yakin) {
            event.preventDefault();
        }
    });
});

// Menampilkan preview foto sebelum disimpan
const inputGambar = document.getElementById('gambar');
const previewGambar = document.getElementById('previewGambar');

if (inputGambar && previewGambar) {
    inputGambar.addEventListener('change', function () {
        const file = inputGambar.files[0];

        if (!file) {
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran foto maksimal 2 MB.');
            inputGambar.value = '';
            return;
        }

        previewGambar.src = URL.createObjectURL(file);
    });
}

// Menghitung jumlah karakter deskripsi
const inputDeskripsi = document.getElementById('deskripsi');
const jumlahKarakter = document.getElementById('jumlahKarakter');

if (inputDeskripsi && jumlahKarakter) {
    const perbaruiJumlah = function () {
        jumlahKarakter.textContent = inputDeskripsi.value.length;
    };

    inputDeskripsi.addEventListener('input', perbaruiJumlah);
    perbaruiJumlah();
}

// Status pesanan langsung tersimpan saat pilihan diganti
document.querySelectorAll('.pilih-status').forEach(function (pilihan) {
    pilihan.addEventListener('change', function () {
        pilihan.form.submit();
    });
});
