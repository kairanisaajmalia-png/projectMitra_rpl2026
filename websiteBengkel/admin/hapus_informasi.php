<!-- POPUP HAPUS (sama dengan popup hapus produk) -->
<div class="popup-overlay" id="hapus-lokasi-<?= $id ?>">

    <a href="#tutup" class="popup-luar" aria-label="Tutup"></a>

    <div class="popup-box">

        <form method="post" action="proses_informasi.php">

            <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
            <input type="hidden" name="aksi" value="hapus">
            <input type="hidden" name="id_info" value="<?= $id ?>">

            <div class="popup-icon">
                <i class="fa-solid fa-trash-can"></i>
            </div>

            <h3>Hapus Informasi?</h3>

            <p>
                Apakah kamu yakin ingin menghapus informasi
                <strong><?= $namaLokasi ?></strong>?
                Data ini akan hilang dari halaman pelanggan.
            </p>

            <div class="popup-actions">
                <a href="#tutup" class="popup-batal">Batal</a>
                <button type="submit" class="popup-konfirmasi">Ya, Hapus</button>
            </div>

        </form>

    </div>

</div>