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

require_once 'auth.php';
require 'koneksi.php';

header('Content-Type: application/json');

// =====================================
// VALIDASI LOGIN DAN INPUT
// =====================================

if (!sudah_login()) {
    echo json_encode([
        'status' => false,
        'pesan' => 'Silakan login terlebih dahulu.'
    ]);
    exit;
}

if (!isset($_POST['id_barang'])) {
    echo json_encode([
        'status' => false,
        'pesan' => 'Produk tidak ditemukan.'
    ]);
    exit;
}

$idBarang = (int) $_POST['id_barang'];

if ($idBarang <= 0) {
    echo json_encode([
        'status' => false,
        'pesan' => 'ID produk tidak valid.'
    ]);
    exit;
}


// =====================================
// AMBIL DATA PRODUK
// =====================================

$query = mysqli_query($koneksi, "
    SELECT
        id_barang,
        nama_produk,
        harga,
        stok
    FROM barang
    WHERE id_barang = '$idBarang'
");

if (!$query || mysqli_num_rows($query) == 0) {
    echo json_encode([
        'status' => false,
        'pesan' => 'Produk tidak ditemukan.'
    ]);
    exit;
}

$produk = mysqli_fetch_assoc($query);

$stok = (int) $produk['stok'];


// =====================================
// CEK STOK KOSONG
// =====================================

if ($stok <= 0) {
    echo json_encode([
        'status' => false,
        'jenis' => 'stok_kosong',
        'pesan' => 'Maaf, stok produk sedang kosong.'
    ]);
    exit;
}


// =====================================
// SIAPKAN KERANJANG
// =====================================

if (!isset($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = [];
}

$jumlahSekarang = isset($_SESSION['keranjang'][$idBarang])
    ? (int) $_SESSION['keranjang'][$idBarang]['jumlah']
    : 0;


// =====================================
// CEK BATAS STOK
// =====================================

if (($jumlahSekarang + 1) > $stok) {
    echo json_encode([
        'status' => false,
        'jenis' => 'stok_tidak_cukup',
        'pesan' => 'Jumlah produk di keranjang sudah mencapai batas stok.'
    ]);
    exit;
}


// =====================================
// TAMBAHKAN PRODUK
// =====================================

if (isset($_SESSION['keranjang'][$idBarang])) {

    $_SESSION['keranjang'][$idBarang]['jumlah']++;

} else {

    $_SESSION['keranjang'][$idBarang] = [
        'id_barang' => $idBarang,
        'nama_produk' => $produk['nama_produk'],
        'harga' => $produk['harga'],
        'jumlah' => 1
    ];

}


// =====================================
// HITUNG TOTAL KERANJANG
// =====================================

require_once __DIR__ . '/keranjang_db.php';
simpan_keranjang($koneksi);

$totalItem = 0;

foreach ($_SESSION['keranjang'] as $item) {
    $totalItem += (int) $item['jumlah'];
}


// =====================================
// RESPON BERHASIL
// =====================================

echo json_encode([
    'status' => true,
    'jenis' => 'berhasil',
    'pesan' => 'Produk berhasil ditambahkan ke keranjang!',
    'total' => $totalItem
]);

exit;

?>
