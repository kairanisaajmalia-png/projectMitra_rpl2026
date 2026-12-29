<?php

// =====================================
// DATA MEREK YANG DIKELOLA
// =====================================

$idMerek = (int) ($_GET['id_merek'] ?? 0);

$stmt = $koneksi->prepare("SELECT id_merek, nama_merek FROM merek WHERE id_merek = ?");
$stmt->bind_param('i', $idMerek);
$stmt->execute();
$merek = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$merek) {
    alihkan('katalog.php');
}

// =====================================
// PENCARIAN DAN PENGURUTAN PRODUK
// =====================================

$cariProduk = trim($_GET['cari_produk'] ?? '');

$daftarUrutan = [
    'harga_terendah'  => 'Harga Terendah',
    'harga_tertinggi' => 'Harga Tertinggi',
    'stok_terendah'   => 'Stok Tersedikit',
    'stok_terbanyak'  => 'Stok Terbanyak',
];

$pengurutan = [
    'harga_terendah'  => 'barang.harga ASC',
    'harga_tertinggi' => 'barang.harga DESC',
    'stok_terendah'   => 'barang.stok ASC',
    'stok_terbanyak'  => 'barang.stok DESC',
];

$urut = is_string($_GET['urut'] ?? null) ? $_GET['urut'] : 'harga_terendah';

if (!isset($daftarUrutan[$urut])) {
    $urut = 'harga_terendah';
}

$like = '%' . $cariProduk . '%';

$stmt = $koneksi->prepare("
    SELECT barang.*, kategori.nama_kategori
    FROM barang
    INNER JOIN kategori ON barang.id_kategori = kategori.id_kategori
    WHERE barang.id_merek = ?
    AND barang.nama_produk LIKE ?
    ORDER BY {$pengurutan[$urut]}
");
$stmt->bind_param('is', $idMerek, $like);
$stmt->execute();
$daftarProduk = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// =====================================
// LINK-LINK HALAMAN
// =====================================

$queryString   = $_SERVER['QUERY_STRING'] ?? '';
$kueriSekarang = ltrim(kueri_aman($queryString), '?');
$linkTambah    = 'tambah_produk.php' . kueri_aman($queryString);
$linkKembali   = 'katalog.php' . kueri_aman(
    http_build_query(array_intersect_key($_GET, ['kategori' => 1, 'cari' => 1]))
);