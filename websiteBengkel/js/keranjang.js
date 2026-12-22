// =====================================
// VARIABEL GLOBAL
// =====================================

let idProdukHapus = null;
let sedangMenghapus = false;
let sedangMengubahJumlah = false;


// =====================================
// POPUP KONFIRMASI HAPUS
// =====================================

function bukaPopupHapus(idBarang) {
    idProdukHapus = idBarang;

    const popup = document.getElementById('popupHapus');

    if (popup) {
        popup.classList.add('aktif');
    }
}

function tutupPopupHapus() {
    const popup = document.getElementById('popupHapus');

    if (popup) {
        popup.classList.remove('aktif');
    }

    if (!sedangMenghapus) {
        idProdukHapus = null;
    }
}


// =====================================
// POPUP NOTIFIKASI
// =====================================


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


function tampilkanNotifikasi(judul, pesan) {

    const popup = document.getElementById('popupNotifikasi');
    const elemenJudul = document.getElementById('judulNotifikasi');
    const elemenPesan = document.getElementById('pesanNotifikasi');
    const ikon = document.getElementById('ikonNotifikasi');

    elemenJudul.textContent = judul;
    elemenPesan.textContent = pesan;

    // Notifikasi berhasil
    if (
        judul.toLowerCase().includes('berhasil') ||
        judul.toLowerCase().includes('dihapus')
    ) {
        ikon.innerHTML = '<i class="fa-solid fa-circle-check"></i>';
        ikon.style.color = '#28a745';

    } else {

        // Notifikasi gagal atau kesalahan
        ikon.innerHTML = '<i class="fa-solid fa-circle-xmark"></i>';
        ikon.style.color = '#e53935';
    }

    popup.classList.add('aktif');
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


function tutupNotifikasi() {
    const popup = document.getElementById('popupNotifikasi');

    if (popup) {
        popup.classList.remove('aktif');
    }
}


// =====================================
// MEMPERBARUI BADGE KERANJANG
// =====================================

function perbaruiBadgeKeranjang(totalItem) {

    // Perbarui jumlah item di Daftar Produk dan Order Summary
    document.querySelectorAll('.jumlah-item-badge, #totalItem').forEach(function(el) {
        el.textContent = totalItem + ' Item';
    });

    // Perbarui jenis produk (berubah jika ada produk dihapus)
    const jenis = document.querySelectorAll('.produk-item').length;

    document.querySelectorAll('#jenisProduk').forEach(function(el) {
        el.textContent = jenis + ' Produk';
    });

    document.querySelectorAll('.jumlah-jenis').forEach(function(el) {
        el.textContent = jenis;
    });

    document.querySelectorAll('.cart-count').forEach(function(badge) {
        badge.textContent = totalItem;
    });
}


// =====================================
// MENGHAPUS PRODUK DARI KERANJANG
// =====================================

function konfirmasiHapus() {

    if (idProdukHapus === null || sedangMenghapus) {
        return;
    }

    sedangMenghapus = true;

    const tombol = document.getElementById('btnKonfirmasiHapus');

    if (tombol) {
        tombol.disabled = true;
        tombol.textContent = 'Menghapus...';
    }

    const idBarang = idProdukHapus;
    const data = new FormData();

    data.append('id_barang', idBarang);

    fetch('hapus_keranjang.php', {
        method: 'POST',
        body: data
    })

    .then(function(response) {
        if (!response.ok) {
            throw new Error('Gagal menghubungi server.');
        }

        return response.json();
    })

    .then(function(hasil) {

        if (!hasil.status) {
            tutupPopupHapus();

            tampilkanNotifikasi(
                'Gagal Menghapus',
                hasil.pesan || 'Produk gagal dihapus dari keranjang.'
            );

            return;
        }

        // Hapus produk dari tampilan
        const produk = document.querySelector(
            '.produk-item[data-id="' + idBarang + '"]'
        );

        if (produk) {
            produk.remove();
        }

        // Perbarui total belanja
        const totalBelanja = document.getElementById('totalBelanja');

        if (totalBelanja) {
            totalBelanja.textContent = hasil.total_belanja;
        }

        // Perbarui badge keranjang
        perbaruiBadgeKeranjang(hasil.total_item);

        tutupPopupHapus();

        // Jika keranjang sudah kosong
        if (hasil.total_item == 0) {

            const daftarProduk = document.getElementById('daftarProduk');
            const content = document.querySelector('.keranjang-content');

            if (daftarProduk) {
                daftarProduk.remove();
            }

            if (content) {

                const keranjangKosong = document.createElement('div');
                keranjangKosong.className = 'keranjang-kosong';

                const judul = document.createElement('h3');
                judul.textContent = 'Keranjang Masih Kosong';

                const keterangan = document.createElement('p');
                keterangan.textContent = 'Belum ada produk yang ditambahkan.';

                keranjangKosong.appendChild(judul);
                keranjangKosong.appendChild(keterangan);

                const aksiKeranjang = content.querySelector('.aksi-keranjang');

                content.insertBefore(keranjangKosong, aksiKeranjang);
            }

        } else {

            tampilkanNotifikasi(
                'Produk Dihapus',
                'Produk berhasil dihapus dari keranjang.'
            );
        }

    })

    .catch(function(error) {

        console.error('Kesalahan hapus produk:', error);

        tutupPopupHapus();

        tampilkanNotifikasi(
            'Terjadi Kesalahan',
            'Produk gagal dihapus. Silakan coba kembali.'
        );

    })

    .finally(function() {

        sedangMenghapus = false;
        idProdukHapus = null;

        if (tombol) {
            tombol.disabled = false;
            tombol.textContent = 'Ya, Hapus';
        }

    });
}


// =====================================
// TAMBAH DAN KURANG JUMLAH PRODUK
// =====================================

document.querySelectorAll('.btn-jumlah').forEach(function(tombol) {

    tombol.addEventListener('click', function() {

        if (sedangMengubahJumlah) {
            return;
        }

        const idBarang = this.dataset.id;

        const aksi = this.classList.contains('btn-tambah-jumlah')
            ? 'tambah'
            : 'kurang';

        const data = new FormData();

        data.append('id_barang', idBarang);
        data.append('aksi', aksi);

        sedangMengubahJumlah = true;

        fetch('update_keranjang.php', {
            method: 'POST',
            body: data
        })

        .then(function(response) {

            if (!response.ok) {
                throw new Error('Gagal menghubungi server.');
            }

            return response.json();
        })

        .then(function(hasil) {

            // Jika perubahan jumlah gagal
            if (!hasil.status) {

                tampilkanNotifikasi(
                    'Tidak Dapat Mengubah Jumlah',
                    hasil.pesan || 'Jumlah produk gagal diperbarui.'
                );

                return;
            }

            // Perbarui jumlah produk
            const elemenJumlah = document.getElementById(
                'jumlah-' + idBarang
            );

            if (elemenJumlah) {
                elemenJumlah.textContent = hasil.jumlah;
            }

            // Perbarui subtotal
            const elemenSubtotal = document.getElementById(
                'subtotal-' + idBarang
            );

            if (elemenSubtotal) {
                elemenSubtotal.textContent = hasil.subtotal;
            }

            // Perbarui total belanja
            const elemenTotal = document.getElementById('totalBelanja');

            if (elemenTotal) {
                elemenTotal.textContent = hasil.total_belanja;
            }

            // Perbarui badge keranjang
            perbaruiBadgeKeranjang(hasil.total_item);

            // Atur tombol jumlah
            const produk = document.querySelector(
                '.produk-item[data-id="' + idBarang + '"]'
            );

            if (produk) {

                const tombolKurang = produk.querySelector('.btn-kurang');

                if (tombolKurang) {
                    tombolKurang.disabled = hasil.jumlah <= 1;
                }

                // Tombol tambah tetap aktif.
                // Pemeriksaan stok dilakukan oleh PHP.
                const tombolTambah = produk.querySelector('.btn-tambah-jumlah');

                if (tombolTambah) {
                    tombolTambah.disabled = false;
                }
            }

        })

        .catch(function(error) {

            console.error('Kesalahan perubahan jumlah:', error);

            tampilkanNotifikasi(
                'Terjadi Kesalahan',
                'Jumlah produk gagal diperbarui. Silakan coba kembali.'
            );

        })

        .finally(function() {
            sedangMengubahJumlah = false;
        });

    });

});


// =====================================
// MENUTUP POPUP KETIKA AREA LUAR DIKLIK
// =====================================

const popupHapus = document.getElementById('popupHapus');

if (popupHapus) {

    popupHapus.addEventListener('click', function(event) {

        if (event.target === this && !sedangMenghapus) {
            tutupPopupHapus();
        }

    });

}

const popupNotifikasi = document.getElementById('popupNotifikasi');

if (popupNotifikasi) {

    popupNotifikasi.addEventListener('click', function(event) {

        if (event.target === this) {
            tutupNotifikasi();
        }

    });

}