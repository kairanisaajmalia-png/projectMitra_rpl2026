<?php

// =====================================
// TAMBAH MEREK
// Form + proses simpan dalam satu halaman.
// Dibuka dari tombol "Tambah" di katalog.php
// =====================================

require_once __DIR__ . '/fungsi_katalog.php';

$kueri     = kueri_aman($_SERVER['QUERY_STRING'] ?? '');
$linkBatal = 'katalog.php' . $kueri;

$daftarKategori = mysqli_fetch_all(
    mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY nama_kategori ASC"),
    MYSQLI_ASSOC
);

$error = '';
$nilai = [
    'nama_merek'  => '',
    'id_kategori' => 0,
];

// =====================================
// PROSES SIMPAN (POST)
// =====================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nilai = [
        'nama_merek'  => trim($_POST['nama_merek'] ?? ''),
        'id_kategori' => (int) ($_POST['id_kategori'] ?? 0),
    ];

    if (!csrf_valid()) {

        $error = 'Sesi tidak valid. Silakan coba lagi.';

    } else {

        try {

            $nama       = $nilai['nama_merek'];
            $idKategori = $nilai['id_kategori'];

            if ($nama === '' || mb_strlen($nama) > 100) {
                throw new RuntimeException('Nama merek wajib diisi (maksimal 100 karakter).');
            }

            if (!in_array($idKategori, array_map('intval', array_column($daftarKategori, 'id_kategori')), true)) {
                throw new RuntimeException('Kategori tidak valid.');
            }

            // Nama merek tidak boleh kembar
            $stmt = $koneksi->prepare("SELECT id_merek FROM merek WHERE LOWER(nama_merek) = LOWER(?)");
            $stmt->bind_param('s', $nama);
            $stmt->execute();
            $kembar = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if ($kembar) {
                throw new RuntimeException('Merek "' . $nama . '" sudah ada.');
            }

            $logo = simpan_gambar($_FILES['logo'] ?? [], 'merekLogo');

            $stmt = $koneksi->prepare("INSERT INTO merek (id_kategori, nama_merek, logo) VALUES (?, ?, ?)");
            $stmt->bind_param('iss', $idKategori, $nama, $logo);
            $stmt->execute();
            $stmt->close();

            set_pesan('success', 'Merek berhasil ditambahkan.');

            alihkan($linkBatal);

        } catch (mysqli_sql_exception $e) {

            // harus lebih dulu, karena mysqli_sql_exception turunan RuntimeException
            $error = 'Terjadi kesalahan pada database.';

        } catch (RuntimeException $e) {

            $error = $e->getMessage();
        }
    }
}

// =====================================
// TAMPILAN
// =====================================

$judul_halaman = 'Tambah Merek';
$menu_aktif    = 'katalog';
$css_halaman   = '../style/katalog_admin.css';
$fontawesome   = true;

require __DIR__ . '/../assets/layout/header_admin.php';

?>

<div class="container">

    <h1 class="judul-katalog">TAMBAH MEREK</h1>

    <div class="form-produk-box">

        <?php if ($error !== '') : ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="post" action="tambah_merek.php<?= htmlspecialchars($kueri) ?>"
              enctype="multipart/form-data">

            <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">

            <div class="mb-3">
                <label class="form-label" for="merekNama">Nama Merek</label>
                <input type="text" class="form-control" id="merekNama"
                       name="nama_merek" maxlength="100" required
                       value="<?= htmlspecialchars($nilai['nama_merek']) ?>">
            </div>

            <div class="mb-3">
                <label class="form-label" for="merekKategori">Kategori</label>
                <select class="form-select" id="merekKategori" name="id_kategori" required>
                    <option value="">Pilih kategori...</option>

                    <?php foreach ($daftarKategori as $kat) : ?>
                        <option value="<?= (int) $kat['id_kategori'] ?>"
                            <?= $nilai['id_kategori'] === (int) $kat['id_kategori'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($kat['nama_kategori']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-4">
                <label class="form-label" for="merekLogo">Logo Merek</label>
                <div class="kotak-file">
                    <input type="file" class="form-control" id="merekLogo"
                           name="logo" accept="image/jpeg,image/png,image/webp">
                    <button type="button" class="tombol-sampah" data-input="merekLogo"
                            title="Hapus gambar" aria-label="Hapus gambar">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </div>
                <div class="form-hint">
                    Opsional. JPG, PNG, atau WEBP, maksimal 2 MB.
                    Logo perlu dipilih ulang jika terjadi kesalahan pada form.
                </div>
            </div>

            <div class="form-aksi">
                <a href="<?= htmlspecialchars($linkBatal) ?>" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>

        </form>

    </div>

</div>

<script src="../js/katalog_admin.js"></script>

<?php require __DIR__ . '/../assets/layout/footer.php'; ?>