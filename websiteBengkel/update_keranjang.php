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

require_once 'koneksi.php';

header('Content-Type: application/json; charset=utf-8');

mysqli_report(MYSQLI_REPORT_OFF);

// =====================================
// FUNGSI MENGIRIM RESPONS JSON
// =====================================

function kirimRespons($status, $pesan, $data = [])
{
    echo json_encode(array_merge([
        'status' => $status,
        'pesan' => $pesan
    ], $data));

    exit;
}

// =====================================
// MEMERIKSA DATA
// =====================================

if (!isset($_POST['id_barang'], $_POST['aksi'])) {
    kirimRespons(false, 'Data perubahan jumlah tidak lengkap.');
}

$idBarang = (int) $_POST['id_barang'];
$aksi = $_POST['aksi'];

if ($idBarang <= 0) {
    kirimRespons(false, 'ID produk tidak valid.');
}

// =====================================
// MEMERIKSA KERANJANG
// =====================================

if (
    !isset($_SESSION['keranjang']) ||
    !isset($_SESSION['keranjang'][$idBarang])
) {
    kirimRespons(false, 'Produk tidak ditemukan dalam keranjang.');
}

// =====================================
// MENGAMBIL DATA PRODUK
// =====================================

$stmt = mysqli_prepare(
    $koneksi,
    "SELECT harga, stok FROM barang WHERE id_barang = ?"
);

if (!$stmt) {
    kirimRespons(false, 'Gagal menyiapkan data produk.');
}

mysqli_stmt_bind_param($stmt, "i", $idBarang);

if (!mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    kirimRespons(false, 'Gagal mengambil data produk.');
}

// Menggunakan bind_result agar tidak bergantung pada mysqlnd
mysqli_stmt_bind_result($stmt, $harga, $stok);

if (!mysqli_stmt_fetch($stmt)) {
    mysqli_stmt_close($stmt);
    kirimRespons(false, 'Produk tidak ditemukan di database.');
}

mysqli_stmt_close($stmt);

$harga = (float) $harga;
$stok = (int) $stok;

// =====================================
// MENGAMBIL JUMLAH SAAT INI
// =====================================

$jumlah = (int) $_SESSION['keranjang'][$idBarang]['jumlah'];

// =====================================
// PROSES TAMBAH JUMLAH
// =====================================

if ($aksi === 'tambah') {

    // Periksa stok hanya ketika menambah
    if ($jumlah >= $stok) {

        kirimRespons(
            false,
            'Stok tidak mencukupi.',
            [
                'jenis' => 'stok_tidak_cukup',
                'stok' => $stok,
                'jumlah' => $jumlah
            ]
        );
    }

    $jumlah++;

// =====================================
// PROSES KURANG JUMLAH
// =====================================

} elseif ($aksi === 'kurang') {

    // Jumlah minimal adalah 1
    if ($jumlah <= 1) {
        kirimRespons(
            false,
            'Jumlah minimal produk adalah 1.'
        );
    }

    // Pengurangan tidak dibatasi oleh stok
    $jumlah--;

// =====================================
// AKSI TIDAK VALID
// =====================================

} else {

    kirimRespons(false, 'Aksi tidak valid.');

}

// =====================================
// MENYIMPAN JUMLAH BARU
// =====================================

$_SESSION['keranjang'][$idBarang]['jumlah'] = $jumlah;

require_once __DIR__ . '/keranjang_db.php';
simpan_keranjang($koneksi);

// =====================================
// MENGHITUNG TOTAL KERANJANG
// =====================================

$totalBelanja = 0;
$totalItem = 0;

foreach ($_SESSION['keranjang'] as $id => $item) {

    $id = (int) $id;
    $jumlahItem = (int) $item['jumlah'];

    $query = mysqli_query(
        $koneksi,
        "SELECT harga FROM barang WHERE id_barang = $id"
    );

    if ($query && mysqli_num_rows($query) > 0) {

        $data = mysqli_fetch_assoc($query);

        $totalBelanja += (float) $data['harga'] * $jumlahItem;
        $totalItem += $jumlahItem;
    }
}

// =====================================
// MENGHITUNG SUBTOTAL
// =====================================

$subtotal = $harga * $jumlah;

// =====================================
// MENGIRIM HASIL
// =====================================

kirimRespons(
    true,
    'Jumlah produk berhasil diperbarui.',
    [
        'jumlah' => $jumlah,
        'stok' => $stok,
        'subtotal' => 'Rp' . number_format($subtotal, 0, ',', '.'),
        'total_belanja' => 'Rp' . number_format($totalBelanja, 0, ',', '.'),
        'total_item' => $totalItem
    ]
);

?>
