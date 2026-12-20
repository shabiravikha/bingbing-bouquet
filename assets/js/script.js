// Elemen yang dipakai untuk pencarian dan filter
const inputCari = document.getElementById('cari');
const filterJenis = document.getElementById('filterJenis');
const filterAcara = document.getElementById('filterAcara');
const semuaKartu = document.querySelectorAll('.kartu-produk');
const pesanKosong = document.getElementById('pesanKosong');

// Menampilkan kartu yang cocok dengan pencarian dan filter
function saringProduk() {
    const kataKunci = inputCari.value.toLowerCase().trim();
    const jenisDipilih = filterJenis.value;
    const acaraDipilih = filterAcara.value;
    let jumlahTampil = 0;

    semuaKartu.forEach(function (kartu) {
        const cocokNama = kartu.dataset.nama.includes(kataKunci);
        const cocokJenis = jenisDipilih === '' || kartu.dataset.jenis === jenisDipilih;
        const cocokAcara = acaraDipilih === '' || kartu.dataset.acara === acaraDipilih;

        if (cocokNama && cocokJenis && cocokAcara) {
            kartu.classList.remove('d-none');
            jumlahTampil++;
        } else {
            kartu.classList.add('d-none');
        }
    });

    pesanKosong.classList.toggle('d-none', jumlahTampil > 0);
}

if (inputCari) {
    inputCari.addEventListener('input', saringProduk);
    filterJenis.addEventListener('change', saringProduk);
    filterAcara.addEventListener('change', saringProduk);

    // Menerapkan filter yang masih tersimpan di browser setelah halaman di-refresh
    window.addEventListener('pageshow', saringProduk);
}

// Membuka popup saat foto buket diklik
const modalElemen = document.getElementById('modalFoto');

if (modalElemen) {
    const modalFoto = new bootstrap.Modal(modalElemen);

    document.querySelectorAll('.foto-produk').forEach(function (foto) {
        foto.addEventListener('click', function () {
            document.getElementById('gambarModal').src = foto.src;
            document.getElementById('gambarModal').alt = foto.alt;
            document.getElementById('judulModal').textContent = foto.alt;
            document.getElementById('deskripsiModal').textContent = foto.dataset.deskripsi;
            modalFoto.show();
        });
    });
}

// Form pemesanan: tampilkan info custom kalau jenis bunga atau acara berbeda dari katalog
const formPesanan = document.getElementById('formPesanan');

if (formPesanan) {
    const pilihJenis = document.getElementById('jenis_bunga_pesanan');
    const pilihAcara = document.getElementById('acara_pesanan');
    const infoCustom = document.getElementById('infoCustom');

    const cekCustom = function () {
        const berbeda = pilihJenis.value !== formPesanan.dataset.jenisAsli
            || pilihAcara.value !== formPesanan.dataset.acaraAsli;
        infoCustom.classList.toggle('d-none', !berbeda);
    };

    pilihJenis.addEventListener('change', cekCustom);
    pilihAcara.addEventListener('change', cekCustom);
    cekCustom();

    // Menghitung jumlah karakter ucapan kartu
    const inputUcapan = document.getElementById('ucapan_kartu');
    const jumlahUcapan = document.getElementById('jumlahUcapan');
    const perbaruiUcapan = function () {
        jumlahUcapan.textContent = inputUcapan.value.length;
    };

    inputUcapan.addEventListener('input', perbaruiUcapan);
    perbaruiUcapan();

    // Mencegah pesanan terkirim dua kali karena tombol diklik berulang
    formPesanan.addEventListener('submit', function () {
        const tombol = formPesanan.querySelector('button[type="submit"]');
        tombol.disabled = true;
        tombol.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Mengirim...';
    });
}
