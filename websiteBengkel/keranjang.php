<?php
require_once __DIR__ . '/auth.php';

if (!sudah_login()) {
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'] ?? '';
    header('Location: login.php');
    exit;
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/koneksi.php';

// =====================================
// PENGATURAN HEADER
// =====================================

$judul_halaman = 'Keranjang Belanja';
$menu_aktif = 'keranjang';
$css_halaman = 'style/keranjang.css';
$fontawesome = true;

// =====================================
// MENGAMBIL DATA KERANJANG
// =====================================

$keranjang = $_SESSION['keranjang'] ?? [];

$totalBelanja = 0;
$totalItem = 0;
$produkTampil = [];

foreach ($keranjang as $idBarang => $item) {

    $idBarang = (int) $idBarang;

    $queryProduk = mysqli_query($koneksi, "
        SELECT *
        FROM barang
        WHERE id_barang = $idBarang
    ");

    if (!$queryProduk || mysqli_num_rows($queryProduk) == 0) {
        continue;
    }

    $produk = mysqli_fetch_assoc($queryProduk);

    $jumlah = (int) $item['jumlah'];
    $harga = (float) $produk['harga'];
    $subtotal = $harga * $jumlah;

    $produkTampil[] = [
        'id' => $idBarang,
        'produk' => $produk,
        'jumlah' => $jumlah,
        'harga' => $harga,
        'subtotal' => $subtotal
    ];

    $totalBelanja += $subtotal;
    $totalItem += $jumlah;
}

// =====================================
// MEMANGGIL HEADER UTAMA
// =====================================

require __DIR__ . '/assets/layout/header.php';

?>

<!-- =====================================
     HALAMAN KERANJANG
===================================== -->

<main class="keranjang-page">

    <!-- JUDUL HALAMAN -->

    <section class="keranjang-heading">

        <div class="heading-text">

            <h1>KERANJANG PESANAN</h1>

        </div>

    </section>


    <!-- =====================================
         LAYOUT DUA KOLOM
    ===================================== -->

    <section class="keranjang-layout">

        <!-- =====================================
             BOX KIRI: DAFTAR PRODUK
        ===================================== -->

        <div class="box-daftar-produk">

            <div class="box-heading">

                <div>
                    <h2>Daftar Produk</h2>

                    <p>
                        Produk yang kamu tambahkan ke keranjang
                    </p>
                </div>

                <span class="jumlah-item-badge">
                    <?= $totalItem ?> Item
                </span>

            </div>


            <?php if (empty($produkTampil)) : ?>

                <!-- KERANJANG KOSONG -->

                <div class="keranjang-kosong">

                    <div class="kosong-icon">
                        <i class="fa-solid fa-cart-shopping"></i>
                    </div>

                    <h3>Keranjang Masih Kosong</h3>

                    <p>
                        Belum ada produk yang ditambahkan.
                        Yuk, cari produk yang kamu butuhkan!
                    </p>

                    <a href="katalog.php" class="btn-kosong-belanja">
                        Lihat Katalog Produk
                    </a>

                </div>

            <?php else : ?>

                <!-- DAFTAR PRODUK YANG BISA DI-SCROLL -->

                <div class="daftar-produk" id="daftarProduk">

                    <?php foreach ($produkTampil as $item) :

                        $idBarang = $item['id'];
                        $produk = $item['produk'];
                        $jumlah = $item['jumlah'];
                        $harga = $item['harga'];
                        $subtotal = $item['subtotal'];

                    ?>

                        <div
                            class="produk-item"
                            data-id="<?= $idBarang ?>"
                        >

                            <!-- GAMBAR PRODUK -->

                            <div class="produk-gambar">

                                <?php if (
                                    !empty($produk['gambar']) &&
                                    file_exists(
                                        __DIR__ . '/assets/' . $produk['gambar']
                                    )
                                ) : ?>

                                    <img
                                        src="assets/<?= htmlspecialchars($produk['gambar']) ?>"
                                        alt="<?= htmlspecialchars($produk['nama_produk']) ?>"
                                    >

                                <?php else : ?>

                                    <div class="gambar-tidak-tersedia">
                                        <i class="fa-regular fa-image"></i>
                                        <span>Gambar tidak tersedia</span>
                                    </div>

                                <?php endif; ?>

                            </div>


                            <!-- INFORMASI PRODUK -->

                            <div class="produk-info">

                                <div class="produk-info-header">

                                    <div class="produk-identitas">

                                        <h3>
                                            <?= htmlspecialchars($produk['nama_produk']) ?>
                                        </h3>

                                        <p class="harga">
                                            Rp<?= number_format($harga, 0, ',', '.') ?>
                                        </p>

                                    </div>

                                    <!-- TOMBOL HAPUS -->

                                    <button
                                        type="button"
                                        class="btn-hapus"
                                        onclick="bukaPopupHapus(<?= $idBarang ?>)"
                                        title="Hapus produk"
                                        aria-label="Hapus produk"
                                    >
                                        <i class="fa-regular fa-trash-can"></i>
                                    </button>

                                </div>


                                <!-- BAGIAN BAWAH PRODUK -->

                                <div class="produk-info-bottom">

                                    <!-- KONTROL JUMLAH -->

                                    <div class="kontrol-jumlah">

                                        <button
                                            type="button"
                                            class="btn-jumlah btn-kurang"
                                            data-id="<?= $idBarang ?>"
                                            <?= ($jumlah <= 1) ? 'disabled' : '' ?>
                                            title="Kurangi jumlah"
                                        >
                                            <i class="fa-solid fa-minus"></i>
                                        </button>

                                        <span
                                            class="jumlah-produk"
                                            id="jumlah-<?= $idBarang ?>"
                                        >
                                            <?= $jumlah ?>
                                        </span>

                                        <button
                                            type="button"
                                            class="btn-jumlah btn-tambah-jumlah"
                                            data-id="<?= $idBarang ?>"
                                            title="Tambah jumlah"
                                        >
                                            <i class="fa-solid fa-plus"></i>
                                        </button>

                                    </div>


                                    <!-- SUBTOTAL -->

                                    <div class="subtotal">

                                        <span>Subtotal</span>

                                        <strong id="subtotal-<?= $idBarang ?>">
                                            Rp<?= number_format($subtotal, 0, ',', '.') ?>
                                        </strong>

                                    </div>

                                </div>

                            </div>

                        </div>

                    <?php endforeach; ?>

                </div>


                <!-- BAGIAN BAWAH BOX PRODUK -->

                <div class="box-footer-produk">

                    <span>
                        <i class="fa-solid fa-box-open"></i>
                        <b class="jumlah-jenis" style="font-weight:inherit"><?= count($produkTampil) ?></b> jenis produk
                    </span>

                    <a href="katalog.php">
                        <i class="fa-solid fa-plus"></i>
                        Tambah Produk
                    </a>

                </div>

            <?php endif; ?>

        </div>


        <!-- =====================================
             BOX KANAN: ORDER SUMMARY
        ===================================== -->

        <aside class="box-order-summary">

            <div class="summary-heading">

                <div class="summary-icon">
                    <i class="fa-solid fa-receipt"></i>
                </div>

                <div>
                    <h2>Order Summary</h2>

                    <p>
                        Ringkasan pesanan kamu
                    </p>
                </div>

            </div>


            <?php if (!empty($produkTampil)) : ?>

                <!-- INFORMASI PESANAN -->

                <div class="summary-detail">

                    <div class="summary-row">

                        <span>Jumlah Produk</span>

                        <strong id="totalItem">
                            <?= $totalItem ?> Item
                        </strong>

                    </div>

                    <div class="summary-row">

                        <span>Jenis Produk</span>

                        <strong id="jenisProduk">
                            <?= count($produkTampil) ?> Produk
                        </strong>

                    </div>

                </div>


                <!-- TOTAL HARGA -->

                <div class="summary-total">

                    <span>Total Harga</span>

                    <strong id="totalBelanja">
                        Rp<?= number_format($totalBelanja, 0, ',', '.') ?>
                    </strong>

                </div>


                <!-- TOMBOL CHECKOUT -->

                <button
                    type="button"
                    class="btn-checkout"
                    onclick="window.location.href='checkout.php'"
                >
                    <span>Checkout Sekarang</span>

                    <i class="fa-solid fa-arrow-right"></i>
                </button>


                <!-- INFORMASI TAMBAHAN -->

                <div class="summary-note">

                    <i class="fa-solid fa-shield-halved"></i>

                    <p>
                        Pastikan produk dan jumlah pesanan
                        sudah sesuai sebelum melanjutkan.
                    </p>

                </div>

            <?php else : ?>

                <div class="summary-empty">

                    <i class="fa-solid fa-bag-shopping"></i>

                    <p>
                        Ringkasan pesanan akan muncul
                        setelah kamu menambahkan produk.
                    </p>

                </div>

                <button
                    type="button"
                    class="btn-checkout btn-checkout-disabled"
                    disabled
                >
                    Checkout Sekarang
                    <i class="fa-solid fa-arrow-right"></i>
                </button>

            <?php endif; ?>

        </aside>

    </section>

</main>


<!-- =====================================
     POPUP KONFIRMASI HAPUS
===================================== -->

<div class="popup-overlay" id="popupHapus">

    <div class="popup-box">

        <div class="popup-icon">
            <i class="fa-solid fa-trash-can"></i>
        </div>

        <h3>Hapus Produk?</h3>

        <p>
            Apakah kamu yakin ingin menghapus produk ini dari keranjang?
        </p>

        <div class="popup-actions">

            <button
                type="button"
                class="popup-batal"
                onclick="tutupPopupHapus()"
            >
                Batal
            </button>

            <button
                type="button"
                class="popup-konfirmasi"
                id="btnKonfirmasiHapus"
                onclick="konfirmasiHapus()"
            >
                Ya, Hapus
            </button>

        </div>

    </div>

</div>


<!-- =====================================
     POPUP NOTIFIKASI
===================================== -->

<div class="popup-overlay" id="popupNotifikasi">

    <div class="popup-box popup-notifikasi-box">

        <div class="popup-icon popup-icon-info" id="ikonNotifikasi">
            <i class="fa-solid fa-circle-check"></i>
        </div>

        <h3 id="judulNotifikasi">Berhasil</h3>

        <p id="pesanNotifikasi"></p>

        <div class="popup-actions">

            <button
                type="button"
                class="popup-konfirmasi"
                onclick="tutupNotifikasi()"
            >
                Mengerti
            </button>

        </div>

    </div>

</div>


<!-- =====================================
     JAVASCRIPT KERANJANG
===================================== -->

<script src="js/keranjang.js"></script>

</body>
</html>