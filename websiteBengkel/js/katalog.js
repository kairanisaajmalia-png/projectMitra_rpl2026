
// =====================================
// PENCARIAN DAN FILTER MEREK
// =====================================

const inputCari = document.getElementById('cariMerek');
const filterKategori = document.getElementById('filterKategori');
const formFilter = document.getElementById('formFilter');

const daftarMerek = document.getElementById('daftarMerek');
const pesanTidakAda = document.getElementById('merekTidakAda');


function cariDanFilterMerek() {

    if (!daftarMerek) {
        return;
    }

    const kataKunci = inputCari.value.toLowerCase().trim();

    const kartuMerek = Array.from(
        daftarMerek.querySelectorAll('.card-merek')
    );

    let jumlahMerek = 0;

    kartuMerek.forEach(function(merek) {

        const nama = merek.dataset.nama;

        if (nama.includes(kataKunci)) {

            merek.style.display = '';
            jumlahMerek++;

        } else {

            merek.style.display = 'none';

        }

    });

    if (pesanTidakAda) {
        pesanTidakAda.style.display =
            jumlahMerek === 0 ? 'block' : 'none';
    }

}


// Pencarian langsung
if (inputCari) {
    inputCari.addEventListener('input', cariDanFilterMerek);
}


// Filter kategori
if (filterKategori) {

    filterKategori.addEventListener('change', function() {
        formFilter.requestSubmit();
    });

}


// =====================================
// NOTIFIKASI KERANJANG
// =====================================

function tampilkanNotifikasi(pesan, jenis) {

    let notifikasi = document.getElementById('notifikasiKeranjang');

    if (!notifikasi) {

        notifikasi = document.createElement('div');
        notifikasi.id = 'notifikasiKeranjang';

        document.body.appendChild(notifikasi);

    }

    notifikasi.className = 'notifikasi-keranjang ' + jenis;
    notifikasi.textContent = pesan;

    // Tampilkan notifikasi
    setTimeout(function() {
        notifikasi.classList.add('muncul');
    }, 10);

    // Hilangkan notifikasi sebelumnya
    clearTimeout(notifikasi.timer);

    notifikasi.timer = setTimeout(function() {
        notifikasi.classList.remove('muncul');
    }, 3000);

}


// =====================================
// TOMBOL PLUS TAMBAH KE KERANJANG
// =====================================

document.querySelectorAll('.btn-tambah').forEach(function(tombol) {

    tombol.addEventListener('click', function() {

        const idBarang = this.dataset.id;
        const tombolAktif = this;

        if (tombolAktif.disabled) {
            return;
        }

        tombolAktif.disabled = true;

        const data = new FormData();
        data.append('id_barang', idBarang);

        fetch('tambah_keranjang.php', {
            method: 'POST',
            body: data
        })

        .then(function(response) {

            if (!response.ok) {
                throw new Error('Terjadi kesalahan pada server.');
            }

            return response.json();

        })

        .then(function(hasil) {

            if (hasil.status) {

                // Perbarui angka badge keranjang
                document.querySelectorAll('.cart-count').forEach(function(badge) {
                    badge.textContent = hasil.total;
                });

                // Notifikasi berhasil
                tampilkanNotifikasi(
                    hasil.pesan || 'Produk berhasil ditambahkan ke keranjang!',
                    'berhasil'
                );

            } else {

                // Notifikasi gagal atau stok kosong
                tampilkanNotifikasi(
                    hasil.pesan || 'Produk gagal ditambahkan ke keranjang.',
                    'gagal'
                );

            }

        })

        .catch(function(error) {

            console.error('Kesalahan:', error);

            tampilkanNotifikasi(
                'Gagal menambahkan produk ke keranjang.',
                'gagal'
            );

        })

        .finally(function() {

            tombolAktif.disabled = false;

        });

    });

});
