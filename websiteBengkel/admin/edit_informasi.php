<!-- =====================================
     MODAL EDIT
===================================== -->
<div class="modal fade" id="modalEdit<?= $id ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">

            <form method="post" action="proses_informasi.php">

                <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
                <input type="hidden" name="aksi" value="edit">
                <input type="hidden" name="id_info" value="<?= $id ?>">

                <div class="modal-header">
                    <h5 class="modal-title">Edit Informasi Bengkel</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label" for="alamat<?= $id ?>">Alamat Bengkel</label>
                        <textarea class="form-control" id="alamat<?= $id ?>" name="alamat"
                                  rows="2" required><?= htmlspecialchars($info['alamat'] ?? '') ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="jam_operasional<?= $id ?>">Jam Operasional</label>
                        <input type="text" class="form-control" id="jam_operasional<?= $id ?>"
                               name="jam_operasional" required
                               value="<?= htmlspecialchars($info['jam_operasional'] ?? '') ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="layanan<?= $id ?>">Layanan Bengkel</label>
                        <textarea class="form-control" id="layanan<?= $id ?>" name="layanan"
                                  rows="2" required><?= htmlspecialchars($info['layanan'] ?? '') ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="kontak<?= $id ?>">Contact Person</label>
                        <input type="text" class="form-control" id="kontak<?= $id ?>"
                               name="kontak" required
                               value="<?= htmlspecialchars($info['kontak'] ?? '') ?>">
                    </div>

                    <div class="mb-1">
                        <label class="form-label" for="peta<?= $id ?>">Koordinat Peta</label>
                        <input type="text" class="form-control" id="peta<?= $id ?>"
                               name="peta" required placeholder="-0.8296,100.3528"
                               value="<?= htmlspecialchars($info['peta'] ?? '') ?>">
                        <div class="form-hint">
                            Format: latitude,longitude. Di Google Maps, klik kanan pada lokasi lalu klik angka koordinatnya untuk menyalin.
                        </div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>

            </form>

        </div>
    </div>
</div>