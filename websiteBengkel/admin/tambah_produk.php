<?php

// =====================================
// TAMBAH PRODUK
// Form + proses simpan dalam satu halaman.
// Dibuka dari tombol "Tambah Produk" di kelola_produk.php
// =====================================

require_once __DIR__ . '/fungsi_katalog.php';

$queryString = $_SERVER['QUERY_STRING'] ?? '';
$kueri       = kueri_aman($queryString);
$idMerekAwal = (int) ($_GET['id_merek'] ?? 0);

$linkBatal = $idMerekAwal > 0 ? 'kelola_produk.php' . $kueri : 'katalog.php';

$error = '';
$nilai = [
    'nama_produk' => '',
    'id_merek'    => $idMerekAwal,
    'harga'       => '',
    'stok'        => '',
];

// =====================================
// PROSES SIMPAN (POST)
// =====================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nilai = [
        'nama_produk' => trim($_POST['nama_produk'] ?? ''),
        'id_merek'    => (int) ($_POST['id_merek'] ?? 0),
        'harga'       => $_POST['harga'] ?? '',
        'stok'        => $_POST['stok'] ?? '',
    ];

    if (!csrf_valid()) {

        $error = 'Sesi tidak valid. Silakan coba lagi.';

    } else {

        try {

            $p = data_produk_dari_post($koneksi);
            $gambar = simpan_gambar($_FILES['gambar'] ?? []);

            $stmt = $koneksi->prepare("
                INSERT INTO barang
                    (id_kategori, id_merek, nama_produk, harga, stok, gambar)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $stmt->bind_param(
                'iisiis',
                $p['id_kategori'], $p['id_merek'], $p['nama'],
                $p['harga'], $p['stok'], $gambar
            );
            $stmt->execute();
            $stmt->close();

            set_pesan('success', 'Produk berhasil ditambahkan.');

            alihkan('kelola_produk.php' . kueri_aman($queryString, ['id_merek' => $p['id_merek']]));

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

$judul_halaman = 'Tambah Produk';
$menu_aktif    = 'katalog';
$css_halaman   = '../style/katalog_admin.css';
$fontawesome   = true;

require __DIR__ . '/../assets/layout/header_admin.php';

?>

<div class="container">

    <h1 class="judul-katalog">TAMBAH PRODUK</h1>

    <div class="form-produk-box">

        <?php if ($error !== '') : ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="post" action="tambah_produk.php<?= htmlspecialchars($kueri) ?>"
              enctype="multipart/form-data">

            <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">

            <div class="mb-3">
                <label class="form-label" for="formNama">Nama Produk</label>
                <input type="text" class="form-control" id="formNama"
                       name="nama_produk" maxlength="150" required
                       value="<?= htmlspecialchars($nilai['nama_produk']) ?>">
            </div>

            <div class="mb-3">
                <label class="form-label" for="formMerek">Merek</label>
                <select class="form-select" id="formMerek" name="id_merek" required>
                    <?= opsi_merek($koneksi, (int) $nilai['id_merek']) ?>
                </select>
                <div class="form-hint">Kategori mengikuti merek yang dipilih.</div>
            </div>

            <div class="row">
                <div class="col-7 mb-3">
                    <label class="form-label" for="formHarga">Harga (Rp)</label>
                    <input type="number" class="form-control" id="formHarga"
                           name="harga" min="0" step="1" required
                           value="<?= htmlspecialchars((string) $nilai['harga']) ?>">
                </div>

                <div class="col-5 mb-3">
                    <label class="form-label" for="formStok">Stok</label>
                    <input type="number" class="form-control" id="formStok"
                           name="stok" min="0" step="1" required
                           value="<?= htmlspecialchars((string) $nilai['stok']) ?>">
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label" for="formGambar">Foto Produk</label>
                <div class="kotak-file">
                    <input type="file" class="form-control" id="formGambar"
                           name="gambar" accept="image/jpeg,image/png,image/webp">
                    <button type="button" class="tombol-sampah" data-input="formGambar"
                            title="Hapus gambar" aria-label="Hapus gambar">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </div>
                <div class="form-hint">
                    Opsional. JPG, PNG, atau WEBP, maksimal 2 MB.
                    Foto perlu dipilih ulang jika terjadi kesalahan pada form.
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