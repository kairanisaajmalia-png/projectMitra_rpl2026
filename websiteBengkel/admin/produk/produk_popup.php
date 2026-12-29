<!-- =====================================
     MODAL EDIT PRODUK
===================================== -->
<div class="modal fade" id="modalProduk" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form method="post" action="kelola_produk.php" enctype="multipart/form-data">

                <input type="hidden" name="hapus_foto" id="hapusFoto" value="0">

                <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
                <input type="hidden" name="id_barang" id="formId" value="">
                <input type="hidden" name="kembali" value="<?= htmlspecialchars($kueriSekarang) ?>">

                <div class="modal-header">
                    <h5 class="modal-title">Edit Produk</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label" for="formNama">Nama Produk</label>
                        <input type="text" class="form-control" id="formNama"
                               name="nama_produk" maxlength="150" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="formMerek">Merek</label>
                        <select class="form-select" id="formMerek" name="id_merek" required>
                            <?= opsi_merek($koneksi) ?>
                        </select>
                        <div class="form-hint">Kategori mengikuti merek yang dipilih.</div>
                    </div>

                    <div class="row">
                        <div class="col-7 mb-3">
                            <label class="form-label" for="formHarga">Harga (Rp)</label>
                            <input type="number" class="form-control" id="formHarga"
                                   name="harga" min="0" step="1" required>
                        </div>

                        <div class="col-5 mb-3">
                            <label class="form-label" for="formStok">Stok</label>
                            <input type="number" class="form-control" id="formStok"
                                   name="stok" min="0" step="1" required>
                        </div>
                    </div>

                    <div class="mb-1">
                        <label class="form-label" for="formGambar">Foto Produk</label>
                        <div class="kotak-file">
                            <input type="file" class="form-control" id="formGambar"
                                   name="gambar" accept="image/jpeg,image/png,image/webp">
                            <button type="button" class="tombol-sampah" data-input="formGambar" data-hapus="hapusFoto"
                                    title="Hapus gambar" aria-label="Hapus gambar">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </div>
                        <div class="form-hint" id="infoGambar">
                            Opsional. JPG, PNG, atau WEBP, maksimal 2 MB.
                        </div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>

            </form>

        </div>
    </div>
</div>


<?php
// =====================================
// POPUP HAPUS PRODUK (murni CSS, dibuka lewat link #hapus-produk-ID)
// Ditaruh di luar kartu supaya posisinya tidak terpengaruh efek hover kartu.
// =====================================
?>

<?php foreach ($daftarProduk as $produk) : ?>

    <div class="popup-overlay" id="hapus-produk-<?= (int) $produk['id_barang'] ?>">

        <a href="#tutup" class="popup-luar" aria-label="Tutup"></a>

        <div class="popup-box">

            <form method="post" action="hapus_produk.php">

                <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
                <input type="hidden" name="id_barang" value="<?= (int) $produk['id_barang'] ?>">
                <input type="hidden" name="kembali" value="<?= htmlspecialchars($kueriSekarang) ?>">

                <div class="popup-icon">
                    <i class="fa-solid fa-trash-can"></i>
                </div>

                <h3>Hapus Produk?</h3>

                <p>
                    Apakah kamu yakin ingin menghapus
                    <strong><?= htmlspecialchars($produk['nama_produk']) ?></strong>?
                    Produk akan hilang dari katalog pelanggan.
                </p>

                <div class="popup-actions">
                    <a href="#tutup" class="popup-batal">Batal</a>
                    <button type="submit" class="popup-konfirmasi">Ya, Hapus</button>
                </div>

            </form>

        </div>

    </div>

<?php endforeach; ?>