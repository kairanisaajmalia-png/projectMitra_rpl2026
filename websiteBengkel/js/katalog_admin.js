// =====================================
// JAVASCRIPT KATALOG ADMIN
// Dipakai oleh katalog.php dan kelola_produk.php.
// (Popup hapus memakai CSS murni, lihat style/katalog_admin.css)
// Setiap bagian hanya berjalan jika elemennya ada di halaman.
// =====================================

// ---------- Pencarian merek & filter kategori ----------
(function () {

    const inputCari = document.getElementById('cariMerek');
    const kategori  = document.getElementById('filterKategori');
    const daftar    = document.getElementById('daftarMerek');
    const pesan     = document.getElementById('merekTidakAda');

    if (inputCari && daftar) {

        inputCari.addEventListener('input', function () {

            const kata = inputCari.value.toLowerCase().trim();
            let jumlah = 0;

            daftar.querySelectorAll('.card-merek').forEach(function (kartu) {

                const cocok = kartu.dataset.nama.includes(kata);

                kartu.style.display = cocok ? '' : 'none';

                if (cocok) {
                    jumlah++;
                }

            });

            if (pesan) {
                pesan.style.display = jumlah === 0 ? 'block' : 'none';
            }

        });

    }

    if (kategori) {

        kategori.addEventListener('change', function () {
            document.getElementById('formFilter').submit();
        });

    }

})();


// ---------- Modal tambah / edit merek ----------
(function () {

    const modal = document.getElementById('modalMerek');

    if (!modal) {
        return;
    }

    modal.addEventListener('show.bs.modal', function (e) {

        const t = e.relatedTarget;

        if (!t) {
            return;
        }

        const edit = t.dataset.mode === 'edit';

        document.getElementById('judulModalMerek').textContent =
            edit ? 'Edit Merek' : 'Tambah Merek';

        document.getElementById('merekAksi').value     = edit ? 'edit' : 'tambah';
        document.getElementById('merekId').value       = edit ? t.dataset.id : '';
        document.getElementById('merekNama').value     = edit ? t.dataset.nama : '';
        document.getElementById('merekKategori').value = edit ? t.dataset.idKategori : '';

        // kosongkan pilihan logo setiap modal dibuka
        document.getElementById('merekLogo').value = '';
        document.getElementById('hapusLogo').value = '0';
        document.getElementById('infoLogo').textContent =
            edit && t.dataset.logo
                ? 'Kosongkan jika tidak ingin mengganti logo saat ini.'
                : 'Opsional. JPG, PNG, atau WEBP, maksimal 2 MB.';

    });

})();


// ---------- Modal edit produk ----------
(function () {

    const modal = document.getElementById('modalProduk');

    if (!modal) {
        return;
    }

    modal.addEventListener('show.bs.modal', function (e) {

        const t = e.relatedTarget;

        if (!t) {
            return;
        }

        document.getElementById('formId').value     = t.dataset.id;
        document.getElementById('formNama').value   = t.dataset.nama;
        document.getElementById('formMerek').value  = t.dataset.idMerek || '';
        document.getElementById('formHarga').value  = t.dataset.harga;
        document.getElementById('formStok').value   = t.dataset.stok;
        document.getElementById('formGambar').value = '';
        document.getElementById('hapusFoto').value  = '0';

        document.getElementById('infoGambar').textContent =
            t.dataset.gambar
                ? 'Kosongkan jika tidak ingin mengganti foto saat ini.'
                : 'Opsional. JPG, PNG, atau WEBP, maksimal 2 MB.';

    });

})();

// ---------- Urutkan produk: kirim form saat pilihan diganti ----------
(function () {

    const pilihan = document.querySelector('.select-urut-produk');

    if (!pilihan) {
        return;
    }

    pilihan.addEventListener('change', function () {
        pilihan.form.submit();
    });

})();


// ---------- Sembunyikan logo merek yang gagal dimuat ----------
(function () {

    document.querySelectorAll('img[data-sembunyikan-jika-gagal]').forEach(function (gambar) {

        function sembunyikan() {
            gambar.style.display = 'none';
        }

        // gambar bisa sudah gagal sebelum script ini berjalan
        if (gambar.complete && gambar.naturalWidth === 0) {
            sembunyikan();
        } else {
            gambar.addEventListener('error', sembunyikan);
        }

    });

})();


// ---------- Tombol tempat sampah di kotak pilih gambar ----------
document.querySelectorAll('.tombol-sampah').forEach(function (tombol) {

    tombol.addEventListener('click', function () {

        const input = document.getElementById(tombol.dataset.input);

        // ada file baru dipilih: batalkan pilihannya saja
        if (input.value !== '') {
            input.value = '';
            return;
        }

        // tidak ada file baru: tandai gambar lama untuk dihapus
        if (tombol.dataset.hapus) {
            document.getElementById(tombol.dataset.hapus).value = '1';
            input.closest('form').querySelector('.kotak-file + .form-hint').textContent =
                'Gambar akan dihapus setelah klik Simpan.';
        }

    });

});