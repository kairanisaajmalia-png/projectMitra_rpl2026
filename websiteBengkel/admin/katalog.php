<?php

// =====================================
// KATALOG ADMIN - DAFTAR MEREK
// Merek dikelola di halaman ini (tambah, edit, hapus lewat proses_merek.php).
// Produk dikelola di kelola_produk.php.
// =====================================

require_once __DIR__ . '/fungsi_katalog.php';

// =====================================
// PARAMETER PENCARIAN DAN FILTER
// =====================================

$cariMerek  = trim($_GET['cari'] ?? '');
$idKategori = (int) ($_GET['kategori'] ?? 0);

$daftarKategori = mysqli_fetch_all(
    mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY nama_kategori ASC"),
    MYSQLI_ASSOC
);

// =====================================
// DATA MEREK
// =====================================

$sql   = "SELECT id_merek, id_kategori, nama_merek, logo FROM merek WHERE nama_merek LIKE ?";
$tipe  = 's';
$param = ['%' . $cariMerek . '%'];

if ($idKategori > 0) {
    $sql   .= " AND id_kategori = ?";
    $tipe  .= 'i';
    $param[] = $idKategori;
}

$sql .= " ORDER BY nama_merek ASC";

$stmt = $koneksi->prepare($sql);
$stmt->bind_param($tipe, ...$param);
$stmt->execute();
$daftarMerek = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Query string saat ini, dikirim balik setelah tambah/edit/hapus merek
$kueriSekarang = ltrim(kueri_aman($_SERVER['QUERY_STRING'] ?? ''), '?');

// =====================================
// TAMPILAN
// =====================================

$judul_halaman = 'Katalog Produk';
$menu_aktif    = 'katalog';
$css_halaman   = '../style/katalog_admin.css';
$fontawesome   = true;

require __DIR__ . '/../assets/layout/header_admin.php';

?>

<div class="container">

    <h1 class="judul-katalog">KATALOG PRODUK</h1>

    <!-- FILTER MEREK -->

    <form method="GET" class="filter-katalog" id="formFilter">

        <input type="text" name="cari" id="cariMerek"
               placeholder="Cari merek produk..."
               value="<?= htmlspecialchars($cariMerek) ?>">

        <select name="kategori" id="filterKategori">
            <option value="">Semua Kategori</option>

            <?php foreach ($daftarKategori as $kat) : ?>
                <option value="<?= (int) $kat['id_kategori'] ?>"
                    <?= $idKategori === (int) $kat['id_kategori'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($kat['nama_kategori']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Cari</button>

    </form>

    <div class="toolbar-admin">

        <h2 class="judul-section">Pilih Merek Produk</h2>

        <a href="tambah_merek.php<?= htmlspecialchars(kueri_aman($_SERVER['QUERY_STRING'] ?? '')) ?>"
           class="btn-tambah-produk">
            <i class="fa-solid fa-plus"></i> Tambah
        </a>

    </div>

    <!-- DAFTAR MEREK -->

    <div class="grid-merek" id="daftarMerek">

        <?php foreach ($daftarMerek as $merek) : ?>

            <?php
            $namaMerek = strtolower(trim($merek['nama_merek']));
            $namaFile  = str_replace(' ', '-', $namaMerek);
            $ekstensi  = $namaMerek === 'michelin' ? 'jpg' : 'png';
            $logoMerek = '../assets/merekLogo/' . $namaFile . '.' . $ekstensi;

            // logo hasil upload ('' artinya logo sudah dihapus)
            if ($merek['logo'] !== null) {
                $logoMerek = $merek['logo'] != '' ? '../assets/' . $merek['logo'] : '';
            }

            $linkKelola = 'kelola_produk.php' . kueri_aman(
                $_SERVER['QUERY_STRING'] ?? '',
                ['id_merek' => (int) $merek['id_merek']]
            );
            ?>

            <div class="card-merek" data-nama="<?= htmlspecialchars($namaMerek) ?>">

                <a href="<?= htmlspecialchars($linkKelola) ?>" class="merek-link">

                    <?php if ($logoMerek !== '') : ?>
                    <img src="<?= htmlspecialchars($logoMerek) ?>"
                         alt="Logo <?= htmlspecialchars($merek['nama_merek']) ?>"
                         class="logo-merek" data-sembunyikan-jika-gagal>
                    <?php endif; ?>

                    <h3><?= htmlspecialchars($merek['nama_merek']) ?></h3>

                    <span class="link-produk">Kelola Produk</span>

                </a>

                <div class="aksi-merek">

                    <button type="button" class="btn-ikon btn-ikon-edit"
                            title="Edit merek" aria-label="Edit merek"
                            data-bs-toggle="modal" data-bs-target="#modalMerek"
                            data-mode="edit"
                            data-id="<?= (int) $merek['id_merek'] ?>"
                            data-nama="<?= htmlspecialchars($merek['nama_merek']) ?>"
                            data-id-kategori="<?= (int) $merek['id_kategori'] ?>"
                            data-logo="<?= $merek['logo'] === '' ? '' : '1' ?>">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </button>

                    <a href="#hapus-merek-<?= (int) $merek['id_merek'] ?>"
                       class="btn-ikon btn-ikon-hapus"
                       title="Hapus merek" aria-label="Hapus merek">
                        <i class="fa-solid fa-trash"></i>
                    </a>

                </div>

            </div>

        <?php endforeach; ?>

    </div>

    <p id="merekTidakAda" class="pesan-kosong"
       style="<?= $daftarMerek ? 'display: none;' : '' ?>">
        Merek tidak ditemukan.
    </p>

</div>


<!-- =====================================
     MODAL TAMBAH / EDIT MEREK
===================================== -->
<div class="modal fade" id="modalMerek" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form method="post" action="proses_merek.php" enctype="multipart/form-data">

                <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
                <input type="hidden" name="hapus_logo" id="hapusLogo" value="0">
                <input type="hidden" name="aksi" id="merekAksi" value="tambah">
                <input type="hidden" name="id_merek" id="merekId" value="">
                <input type="hidden" name="kembali" value="<?= htmlspecialchars($kueriSekarang) ?>">

                <div class="modal-header">
                    <h5 class="modal-title" id="judulModalMerek">Tambah Merek</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label" for="merekNama">Nama Merek</label>
                        <input type="text" class="form-control" id="merekNama"
                               name="nama_merek" maxlength="100" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="merekKategori">Kategori</label>
                        <select class="form-select" id="merekKategori" name="id_kategori" required>
                            <option value="">Pilih kategori...</option>

                            <?php foreach ($daftarKategori as $kat) : ?>
                                <option value="<?= (int) $kat['id_kategori'] ?>">
                                    <?= htmlspecialchars($kat['nama_kategori']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-1">
                        <label class="form-label" for="merekLogo">Logo Merek</label>
                        <div class="kotak-file">
                            <input type="file" class="form-control" id="merekLogo"
                                   name="logo" accept="image/jpeg,image/png,image/webp">
                            <button type="button" class="tombol-sampah" data-input="merekLogo" data-hapus="hapusLogo"
                                    title="Hapus gambar" aria-label="Hapus gambar">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </div>
                        <div class="form-hint" id="infoLogo">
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
// POPUP HAPUS MEREK (murni CSS, dibuka lewat link #hapus-merek-ID)
// Ditaruh di luar kartu supaya posisinya tidak terpengaruh efek hover kartu.
// =====================================
?>

<?php foreach ($daftarMerek as $merek) : ?>

    <div class="popup-overlay" id="hapus-merek-<?= (int) $merek['id_merek'] ?>">

        <a href="#tutup" class="popup-luar" aria-label="Tutup"></a>

        <div class="popup-box">

            <form method="post" action="proses_merek.php">

                <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
                <input type="hidden" name="aksi" value="hapus">
                <input type="hidden" name="id_merek" value="<?= (int) $merek['id_merek'] ?>">
                <input type="hidden" name="kembali" value="<?= htmlspecialchars($kueriSekarang) ?>">

                <div class="popup-icon">
                    <i class="fa-solid fa-trash-can"></i>
                </div>

                <h3>Hapus Merek?</h3>

                <p>
                    Apakah kamu yakin ingin menghapus merek
                    <strong><?= htmlspecialchars($merek['nama_merek']) ?></strong>?
                    Merek yang masih memiliki produk tidak bisa dihapus.
                </p>

                <div class="popup-actions">
                    <a href="#tutup" class="popup-batal">Batal</a>
                    <button type="submit" class="popup-konfirmasi">Ya, Hapus</button>
                </div>

            </form>

        </div>

    </div>

<?php endforeach; ?>

<script src="../js/katalog_admin.js"></script>

<?php require __DIR__ . '/../assets/layout/footer.php'; ?>