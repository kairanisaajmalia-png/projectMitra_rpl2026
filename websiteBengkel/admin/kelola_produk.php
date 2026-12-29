<?php

// =====================================
// KELOLA PRODUK
// Daftar produk satu merek + edit produk.
// Tambah produk  -> tambah_produk.php
// Hapus produk   -> hapus_produk.php
// =====================================

require_once __DIR__ . '/fungsi_katalog.php';

require __DIR__ . '/produk/produk_proses_edit.php';

require __DIR__ . '/produk/produk_data.php';

// =====================================
// TAMPILAN
// =====================================

$judul_halaman = 'Kelola Produk';
$menu_aktif    = 'katalog';
$css_halaman   = '../style/katalog_admin.css';
$fontawesome   = true;

require __DIR__ . '/../assets/layout/header_admin.php';

?>

<div class="container">

    <h1 class="judul-katalog">KATALOG PRODUK</h1>

    <!-- PENCARIAN & PENGURUTAN PRODUK -->

    <form method="GET" class="filter-detail-produk">

        <input type="hidden" name="id_merek" value="<?= $idMerek ?>">
        <input type="hidden" name="kategori" value="<?= htmlspecialchars((string) ($_GET['kategori'] ?? '')) ?>">
        <input type="hidden" name="cari" value="<?= htmlspecialchars((string) ($_GET['cari'] ?? '')) ?>">

        <input type="text" name="cari_produk" class="input-cari-produk"
               placeholder="Cari nama produk..."
               value="<?= htmlspecialchars($cariProduk) ?>">

        <select name="urut" class="select-urut-produk">
            <?php foreach ($daftarUrutan as $nilai => $label) : ?>
                <option value="<?= $nilai ?>" <?= $urut === $nilai ? 'selected' : '' ?>>
                    <?= htmlspecialchars($label) ?>
                </option>
            <?php endforeach; ?>
        </select>

    </form>

    <div class="toolbar-admin">

        <a href="<?= htmlspecialchars($linkKembali) ?>" class="btn-kembali-produk">
            Kembali
        </a>

        <a href="<?= htmlspecialchars($linkTambah) ?>" class="btn-tambah-produk">
            <i class="fa-solid fa-plus"></i> Tambah Produk
        </a>

    </div>

    <h2 class="judul-section">
        Daftar Produk <?= htmlspecialchars($merek['nama_merek']) ?>
    </h2>

    <div class="grid-produk">

        <?php if ($daftarProduk) : ?>

            <?php foreach ($daftarProduk as $produk) : ?>

                <div class="card-produk">

                    <div class="foto-produk">
                        <?php if (!empty($produk['gambar'])) : ?>
                            <img src="../assets/<?= htmlspecialchars($produk['gambar']) ?>"
                                 alt="<?= htmlspecialchars($produk['nama_produk']) ?>">
                        <?php else : ?>
                            <div class="tanpa-gambar">Foto Produk</div>
                        <?php endif; ?>
                    </div>

                    <div class="detail-produk">

                        <h3><?= htmlspecialchars($produk['nama_produk']) ?></h3>

                        <p class="kategori"><?= htmlspecialchars($produk['nama_kategori']) ?></p>

                        <p class="harga">
                            Rp <?= number_format((int) $produk['harga'], 0, ',', '.') ?>
                        </p>

                        <p class="stok">Stok: <?= (int) $produk['stok'] ?></p>

                        <div class="aksi-produk">

                            <button type="button" class="btn-ikon btn-ikon-edit"
                                    title="Edit produk" aria-label="Edit produk"
                                    data-bs-toggle="modal" data-bs-target="#modalProduk"
                                    data-id="<?= (int) $produk['id_barang'] ?>"
                                    data-nama="<?= htmlspecialchars($produk['nama_produk']) ?>"
                                    data-id-merek="<?= (int) $produk['id_merek'] ?>"
                                    data-harga="<?= (int) $produk['harga'] ?>"
                                    data-stok="<?= (int) $produk['stok'] ?>"
                                    data-gambar="<?= htmlspecialchars($produk['gambar'] ?? '') ?>">
                                <i class="fa-solid fa-pen-to-square"></i>
                                <span>Edit</span>
                            </button>

                            <a href="#hapus-produk-<?= (int) $produk['id_barang'] ?>"
                               class="btn-ikon btn-ikon-hapus"
                               title="Hapus produk" aria-label="Hapus produk">
                                <i class="fa-solid fa-trash"></i>
                                <span>Hapus</span>
                            </a>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php else : ?>

            <p class="pesan-kosong">
                <?= $cariProduk !== '' ? 'Produk tidak ditemukan.' : 'Belum ada produk untuk merek ini.' ?>
            </p>

        <?php endif; ?>

    </div>

</div>


<?php require __DIR__ . '/produk/produk_popup.php'; ?>


<script src="../js/katalog_admin.js"></script>

<?php require __DIR__ . '/../assets/layout/footer.php'; ?>