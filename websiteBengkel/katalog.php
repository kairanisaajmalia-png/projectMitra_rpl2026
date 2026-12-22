
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require 'koneksi.php';
require 'auth.php';

// =====================================
// HAK AKSES
// =====================================

if (!sudah_login()) {
    header('Location: login.php');
    exit;
}


// =====================================
// PENGATURAN HEADER
// =====================================

$judul_halaman = 'Katalog Produk';
$menu_aktif = 'katalog';


// =====================================
// DATA KATEGORI
// =====================================

$queryKategori = mysqli_query($koneksi, "
    SELECT *
    FROM kategori
    ORDER BY nama_kategori ASC
");


// =====================================
// PENCARIAN DAN FILTER
// =====================================

// PENCARIAN MEREK
$cariMerek = isset($_GET['cari'])
    ? mysqli_real_escape_string($koneksi, $_GET['cari'])
    : '';

// PENCARIAN PRODUK
$cariProduk = isset($_GET['cari_produk'])
    ? mysqli_real_escape_string($koneksi, $_GET['cari_produk'])
    : '';

// FILTER KATEGORI
$idKategori = isset($_GET['kategori'])
    ? mysqli_real_escape_string($koneksi, $_GET['kategori'])
    : '';

// MEREK YANG DIPILIH
$idMerekDipilih = isset($_GET['id_merek'])
    ? mysqli_real_escape_string($koneksi, $_GET['id_merek'])
    : (isset($_GET['merek'])
        ? mysqli_real_escape_string($koneksi, $_GET['merek'])
        : '');


// =====================================
// PILIHAN PENGURUTAN PRODUK
// =====================================

$urut = isset($_GET['urut']) && is_string($_GET['urut'])
    ? $_GET['urut']
    : 'harga_terendah';

$daftarUrutan = [
    'harga_terendah' => 'Harga Terendah',
    'harga_tertinggi' => 'Harga Tertinggi',
    'stok_terendah' => 'Stok Tersedikit',
    'stok_terbanyak' => 'Stok Terbanyak'
];

$pengurutan = [
    'harga_terendah' => 'barang.harga ASC',
    'harga_tertinggi' => 'barang.harga DESC',
    'stok_terendah' => 'barang.stok ASC',
    'stok_terbanyak' => 'barang.stok DESC'
];

if (!array_key_exists($urut, $daftarUrutan)) {
    $urut = 'harga_terendah';
}


// =====================================
// DATA MEREK
// =====================================

$sqlMerek = "
    SELECT DISTINCT
        merek.id_merek,
        merek.nama_merek

    FROM merek

    INNER JOIN barang
        ON merek.id_merek = barang.id_merek

    WHERE merek.nama_merek LIKE '%$cariMerek%'
";

if ($idKategori != '') {
    $sqlMerek .= "
        AND barang.id_kategori = '$idKategori'
    ";
}

$sqlMerek .= "
    ORDER BY merek.nama_merek ASC
";

$queryMerek = mysqli_query($koneksi, $sqlMerek);


// =====================================
// DATA PRODUK
// =====================================

$queryProduk = null;

if ($idMerekDipilih != '') {

    $queryProduk = mysqli_query($koneksi, "
        SELECT
            barang.*,
            merek.nama_merek,
            kategori.nama_kategori

        FROM barang

        INNER JOIN merek
            ON barang.id_merek = merek.id_merek

        INNER JOIN kategori
            ON barang.id_kategori = kategori.id_kategori

        WHERE barang.id_merek = '$idMerekDipilih'

        AND barang.nama_produk LIKE '%$cariProduk%'

        ORDER BY {$pengurutan[$urut]}
    ");
}


// =====================================
// CSS HALAMAN
// =====================================

$css_halaman = 'style/katalog.css';


// =====================================
// HEADER WEBSITE
// =====================================

require __DIR__ . '/assets/layout/header.php';

?>

<!-- CSS TAMBAHAN FITUR KERANJANG -->
<link rel="stylesheet" href="style/katalog-tambahan.css">


<div class="container">

    <!-- JUDUL KATALOG -->
    <h1 class="judul-katalog">
        KATALOG PRODUK
    </h1>


    <!-- =====================================
         FILTER KATALOG
    ====================================== -->

    <?php if ($idMerekDipilih == '') { ?>

        <form method="GET" class="filter-katalog" id="formFilter">

            <!-- PENCARIAN MEREK -->

            <input
                type="text"
                name="cari"
                id="cariMerek"
                placeholder="Cari merek produk..."
                value="<?php echo htmlspecialchars($cariMerek); ?>"
            >

            <!-- DROPDOWN KATEGORI -->

            <select name="kategori" id="filterKategori">

                <option value="">Semua Kategori</option>

                <?php while ($kategori = mysqli_fetch_assoc($queryKategori)) { ?>

                    <option
                        value="<?php echo $kategori['id_kategori']; ?>"
                        <?php
                        echo ($idKategori == $kategori['id_kategori'])
                            ? 'selected'
                            : '';
                        ?>
                    >
                        <?php echo htmlspecialchars($kategori['nama_kategori']); ?>
                    </option>

                <?php } ?>

            </select>

            <button type="submit">
                Cari
            </button>

        </form>

    <?php } else { ?>

        <!-- =====================================
             PENCARIAN DAN PENGURUTAN DETAIL PRODUK
        ====================================== -->

        <form method="GET" class="filter-detail-produk">

            <input
                type="hidden"
                name="id_merek"
                value="<?php echo htmlspecialchars($idMerekDipilih); ?>"
            >

            <input
                type="hidden"
                name="kategori"
                value="<?php echo htmlspecialchars($idKategori); ?>"
            >

            <input
                type="hidden"
                name="cari"
                value="<?php echo htmlspecialchars($cariMerek); ?>"
            >

            <!-- PENCARIAN PRODUK 70% -->

            <input
                type="text"
                name="cari_produk"
                id="cariProduk"
                class="input-cari-produk"
                placeholder="Cari nama produk..."
                value="<?php echo htmlspecialchars($cariProduk); ?>"
            >

            <!-- PENGURUTAN 30% -->

            <select
                name="urut"
                id="urutProduk"
                class="select-urut-produk"
                onchange="this.form.submit()"
            >

                <?php foreach ($daftarUrutan as $nilai => $label) { ?>

                    <option
                        value="<?php echo $nilai; ?>"
                        <?php echo ($urut == $nilai) ? 'selected' : ''; ?>
                    >
                        <?php echo htmlspecialchars($label); ?>
                    </option>

                <?php } ?>

            </select>

        </form>

    <?php } ?>


    <?php if ($idMerekDipilih == '') { ?>


        <!-- =====================================
             DAFTAR MEREK
        ====================================== -->

        <h2 class="judul-section">
            Pilih Merek Produk
        </h2>

        <div class="grid-merek" id="daftarMerek">

            <?php if ($queryMerek && mysqli_num_rows($queryMerek) > 0) { ?>

                <?php while ($merek = mysqli_fetch_assoc($queryMerek)) { ?>

                    <?php

                    $namaMerek = strtolower(trim($merek['nama_merek']));

                    $namaFile = str_replace(' ', '-', $namaMerek);

                    if ($namaMerek == 'michelin') {
                        $ekstensi = 'jpg';
                    } else {
                        $ekstensi = 'png';
                    }

                    $logoMerek = "assets/merekLogo/" . $namaFile . "." . $ekstensi;

                    ?>

                    <a
                        href="katalog.php?id_merek=<?php echo $merek['id_merek']; ?>&kategori=<?php echo urlencode($idKategori); ?>&cari=<?php echo urlencode($cariMerek); ?>"
                        class="card-merek"
                        data-nama="<?php echo htmlspecialchars(strtolower($merek['nama_merek'])); ?>"
                    >

                        <img
                            src="<?php echo htmlspecialchars($logoMerek); ?>"
                            alt="Logo <?php echo htmlspecialchars($merek['nama_merek']); ?>"
                            class="logo-merek"
                        >

                        <h3>
                            <?php echo htmlspecialchars($merek['nama_merek']); ?>
                        </h3>

                        <span class="link-produk">
                            Lihat Produk
                        </span>

                    </a>

                <?php } ?>

            <?php } ?>

        </div>

        <p
            id="merekTidakAda"
            class="pesan-kosong"
            style="display: none;"
        >
            Merek tidak ditemukan.
        </p>


    <?php } else { ?>


        <!-- =====================================
             DETAIL PRODUK MEREK
        ====================================== -->

        <a
            href="katalog.php?kategori=<?php echo urlencode($idKategori); ?>&cari=<?php echo urlencode($cariMerek); ?>"
            class="btn-kembali-produk"
        >
            Kembali
        </a>


        <h2 class="judul-section">
            Daftar Produk
        </h2>


        <!-- =====================================
             KARTU PRODUK
        ====================================== -->

        <div class="grid-produk">

            <?php if ($queryProduk && mysqli_num_rows($queryProduk) > 0) { ?>

                <?php while ($produk = mysqli_fetch_assoc($queryProduk)) { ?>

                    <div class="card-produk">

                        <!-- FOTO PRODUK -->

                        <div class="foto-produk">

                            <?php if (!empty($produk['gambar'])) { ?>

                                <img
                                    src="assets/<?php echo htmlspecialchars($produk['gambar']); ?>"
                                    alt="<?php echo htmlspecialchars($produk['nama_produk']); ?>"
                                >

                            <?php } else { ?>

                                <div class="tanpa-gambar">
                                    Foto Produk
                                </div>

                            <?php } ?>

                        </div>


                        <!-- DETAIL PRODUK -->

                        <div class="detail-produk">

                            <h3>
                                <?php echo htmlspecialchars($produk['nama_produk']); ?>
                            </h3>

                            <p class="kategori">
                                <?php echo htmlspecialchars($produk['nama_kategori']); ?>
                            </p>


                            <!-- HARGA DAN TOMBOL PLUS -->

                            <div class="baris-harga">

                                <p class="harga">
                                    Rp <?php echo number_format($produk['harga'], 0, ',', '.'); ?>
                                </p>

                                <button
                                    type="button"
                                    class="btn-tambah"
                                    data-id="<?php echo $produk['id_barang']; ?>"
                                    data-stok="<?php echo $produk['stok']; ?>"
                                    title="Tambah ke keranjang"
                                    <?php echo ((int) $produk['stok'] <= 0) ? 'disabled' : ''; ?>
                                >
                                    <span class="ikon-plus"></span>
                                </button>

                            </div>


                            <p class="stok">
                                Stok:
                                <?php echo htmlspecialchars($produk['stok']); ?>
                            </p>

                        </div>

                    </div>

                <?php } ?>

            <?php } else { ?>

                <p class="pesan-kosong">
                    <?php
                    echo ($cariProduk != '')
                        ? 'Produk tidak ditemukan.'
                        : 'Belum ada produk untuk merek ini.';
                    ?>
                </p>

            <?php } ?>

        </div>

    <?php } ?>

</div>


<!-- JAVASCRIPT TERPISAH -->

<script src="js/katalog.js"></script>


<?php

// FOOTER WEBSITE
require __DIR__ . '/assets/layout/footer.php';

?>
