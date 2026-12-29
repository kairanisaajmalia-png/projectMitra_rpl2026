<?php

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
        merek.nama_merek,
        merek.logo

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