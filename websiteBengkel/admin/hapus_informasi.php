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

            <!-- Bengkel utama dihapus: pilih cabang yang menggantikan -->
            <?php if ($i === 0 && count($daftarInfo) > 1) : ?>
                <div class="mb-3 text-start">
                    <label class="form-label" for="pengganti<?= $id ?>">Bengkel utama yang baru</label>
                    <select class="form-select" id="pengganti<?= $id ?>" name="id_pengganti" required>
                        <option value="">Pilih cabang...</option>

                        <?php foreach (array_slice($daftarInfo, 1) as $cabang) : ?>
                            <option value="<?= (int) $cabang['id_info'] ?>">
                                <?= htmlspecialchars($cabang['alamat']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php endif; ?>

            <div class="popup-actions">
                <a href="#tutup" class="popup-batal">Batal</a>
                <button type="submit" class="popup-konfirmasi">Ya, Hapus</button>
            </div>

        </form>

    </div>

</div>