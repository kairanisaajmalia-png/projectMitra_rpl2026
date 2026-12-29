<?php
require_once __DIR__ . '/auth.php';

if (!sudah_login()) {
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'] ?? '';
    header('Location: login.php');
    exit;
}


header('Content-Type: application/json');

// =====================================
// MEMERIKSA ID BARANG
// =====================================

if (!isset($_POST['id_barang'])) {
    echo json_encode([
        'status' => false,
        'pesan' => 'ID produk tidak ditemukan.'
    ]);
    exit;
}

$idBarang = (int) $_POST['id_barang'];

// =====================================
// MENGHAPUS PRODUK DARI KERANJANG
// =====================================

if (isset($_SESSION['keranjang'][$idBarang])) {

    unset($_SESSION['keranjang'][$idBarang]);

    require_once __DIR__ . '/koneksi.php';
    require_once __DIR__ . '/keranjang_db.php';
    simpan_keranjang($koneksi);

    // =====================================
    // MENGHITUNG TOTAL ITEM
    // =====================================

    $totalItem = 0;
    $totalBelanja = 0;

    if (!empty($_SESSION['keranjang'])) {

        foreach ($_SESSION['keranjang'] as $item) {

            $jumlah = (int) $item['jumlah'];
            $harga = (float) $item['harga'];

            $totalItem += $jumlah;
            $totalBelanja += $harga * $jumlah;
        }
    }

    // =====================================
    // MENGIRIM HASIL KE JAVASCRIPT
    // =====================================

    echo json_encode([
        'status' => true,
        'pesan' => 'Produk berhasil dihapus.',
        'total_item' => $totalItem,
        'total_belanja' => 'Rp' . number_format(
            $totalBelanja,
            0,
            ',',
            '.'
        )
    ]);

} else {

    echo json_encode([
        'status' => false,
        'pesan' => 'Produk tidak ditemukan di keranjang.'
    ]);
}

exit;
?>