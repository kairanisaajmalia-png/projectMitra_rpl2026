<?php

require_once __DIR__ . '/../koneksi.php';
require_once __DIR__ . '/../auth.php';

// Hanya admin (dan owner) yang boleh membuka halaman ini
if (!punya_akses('kelola_info_toko')) {

    if (!sudah_login()) {
        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'] ?? '';
        header('Location: ../login.php');
        exit;
    }

    http_response_code(403);
    echo "<h3>403 - Anda tidak memiliki akses ke halaman ini.</h3>";
    echo "<a href='../landing.php'>Kembali</a>";
    exit;
}

// Isian sebelumnya (kalau penyimpanan gagal)
$isian = $_SESSION['isian_info'] ?? [];
unset($_SESSION['isian_info']);

$judul_halaman = 'Tambah Informasi Bengkel';
$menu_aktif    = 'informasi';
$css_halaman   = '../style/informasi_admin.css?v=3';
$fontawesome   = true;

require __DIR__ . '/../assets/layout/header_admin.php';

?>

<section class="information-section">

    <h1 class="judul-informasi">TAMBAH BENGKEL</h1>

    <div class="form-lokasi">

        <form method="post" action="proses_informasi.php">

            <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
            <input type="hidden" name="aksi" value="tambah">

            <div class="mb-3">
                <label class="form-label" for="alamat">Alamat Bengkel</label>
                <textarea class="form-control" id="alamat" name="alamat" maxlength="255" required rows="2"><?= htmlspecialchars($isian['alamat'] ?? '') ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label" for="jam_operasional">Jam Operasional</label>
                <input type="text" class="form-control" id="jam_operasional" name="jam_operasional" maxlength="100" required
                       value="<?= htmlspecialchars($isian['jam_operasional'] ?? '') ?>">
                <div class="form-hint">Contoh: Senin-Minggu 08.00-17.00</div>
            </div>

            <div class="mb-3">
                <label class="form-label" for="layanan">Layanan Bengkel</label>
                <textarea class="form-control" id="layanan" name="layanan" maxlength="1000" required rows="2"><?= htmlspecialchars($isian['layanan'] ?? '') ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label" for="kontak">Contact Person</label>
                <input type="text" class="form-control" id="kontak" name="kontak" maxlength="20" required
                       value="<?= htmlspecialchars($isian['kontak'] ?? '') ?>">
                <div class="form-hint">Contoh: 081234567890. Boleh sama dengan nomor bengkel utama.</div>
            </div>

            <div class="mb-3">
                <label class="form-label" for="peta">Koordinat Peta</label>
                <input type="text" class="form-control" id="peta" name="peta" maxlength="255" required
                       value="<?= htmlspecialchars($isian['peta'] ?? '') ?>">
                <div class="form-hint">Di Google Maps, klik kanan pada lokasi lalu klik angka koordinatnya untuk menyalin. Contoh: -0.8763,100.3871</div>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="informasi.php" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>

        </form>

    </div>

</section>

<?php require __DIR__ . '/../assets/layout/footer.php'; ?>