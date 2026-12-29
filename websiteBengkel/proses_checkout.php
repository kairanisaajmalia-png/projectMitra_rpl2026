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
// CEK REQUEST
// =====================================

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: checkout.php');
    exit;
}

// =====================================
// MENGAMBIL DATA FORM
// =====================================

$nama = trim($_POST['nama'] ?? '');
$hp = trim($_POST['no_hp'] ?? '');
$layanan = $_POST['layanan'] ?? '';
$metode = $_POST['metode'] ?? '';
$catatan = trim($_POST['catatan'] ?? '');

$daftarLayanan = [
    'Self Service',
    'Full Service'
];

// Daftar metode: Bayar di bengkel + e-wallet aktif dari database
$daftarMetode = ['Bayar di bengkel'];

$query = mysqli_query($koneksi, "
    SELECT nama FROM metode_pembayaran
    WHERE aktif = 1
");

if ($query) {
    while ($baris = mysqli_fetch_assoc($query)) {
        $daftarMetode[] = $baris['nama'];
    }
}

// =====================================
// MENYIMPAN DATA FORM SEMENTARA
// =====================================

$_SESSION['checkout_form'] = [
    'nama' => $nama,
    'no_hp' => $hp,
    'layanan' => $layanan,
    'metode' => $metode,
    'catatan' => $catatan
];

// =====================================
// VALIDASI DATA
// =====================================

if (
    $nama === '' ||
    $hp === '' ||
    !preg_match('/^\+?[0-9]{9,15}$/', $hp) ||
    !in_array($layanan, $daftarLayanan, true) ||
    !in_array($metode, $daftarMetode, true) ||
    strlen($nama) > 100 ||
    strlen($catatan) > 255
) {

    $_SESSION['checkout_error'] =
        'Periksa kembali data pesanan Anda.';

    header('Location: checkout.php');
    exit;
}

// =====================================
// VALIDASI BUKTI PEMBAYARAN
// =====================================

function gagalCheckout($pesan)
{
    $_SESSION['checkout_error'] = $pesan;

    header('Location: checkout.php');
    exit;
}

$buktiFile = null;

if ($metode !== 'Bayar di bengkel') {

    $upload = $_FILES['bukti_pembayaran'] ?? null;

    if (!$upload || $upload['error'] === UPLOAD_ERR_NO_FILE) {
        gagalCheckout('Unggah bukti pembayaran terlebih dahulu.');
    }

    if ($upload['error'] !== UPLOAD_ERR_OK) {
        gagalCheckout('Bukti pembayaran gagal diunggah. Silakan coba lagi.');
    }

    if ($upload['size'] > 2 * 1024 * 1024) {
        gagalCheckout('Ukuran bukti pembayaran maksimal 2 MB.');
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($upload['tmp_name']);

    $tipeDiizinkan = [
        'image/png' => 'png',
        'image/jpeg' => 'jpg',
        'application/pdf' => 'pdf'
    ];

    if (!isset($tipeDiizinkan[$mime])) {
        gagalCheckout('Bukti pembayaran harus berformat PNG, JPG, atau PDF.');
    }

    $buktiFile = 'bukti_'
        . date('YmdHis')
        . '_'
        . bin2hex(random_bytes(6))
        . '.'
        . $tipeDiizinkan[$mime];
}

// =====================================
// MENGAMBIL DATA KERANJANG
// =====================================

$items = [];
$total = 0;

foreach ($_SESSION['keranjang'] ?? [] as $id => $item) {

    $id = (int) $id;

    $query = mysqli_query($koneksi, "
        SELECT * FROM barang
        WHERE id_barang = $id
    ");

    $produk = mysqli_fetch_assoc($query);

    if (!$produk) {
        continue;
    }

    $jumlah = (int) $item['jumlah'];

    if ($jumlah <= 0) {
        continue;
    }

    $harga = (int) $produk['harga'];

    $items[] = [
        'id' => $id,
        'nama' => $produk['nama_produk'],
        'harga' => $harga,
        'stok' => (int) $produk['stok'],
        'jumlah' => $jumlah
    ];

    $total += $harga * $jumlah;
}

// =====================================
// CEK KERANJANG KOSONG
// =====================================

if (empty($items)) {

    $_SESSION['checkout_error'] =
        'Keranjang belanja Anda kosong atau produk tidak tersedia.';

    header('Location: keranjang.php');
    exit;
}

// =====================================
// VALIDASI STOK
// =====================================

foreach ($items as $item) {

    if ($item['jumlah'] > $item['stok']) {

        $_SESSION['checkout_error'] =
            'Stok ' . $item['nama'] . ' tidak mencukupi.';

        header('Location: checkout.php');
        exit;
    }
}

// =====================================
// PENGAMAN DATA SQL
// =====================================

$namaAman = mysqli_real_escape_string($koneksi, $nama);
$hpAman = mysqli_real_escape_string($koneksi, $hp);
$layananAman = mysqli_real_escape_string($koneksi, $layanan);
$metodeAman = mysqli_real_escape_string($koneksi, $metode);
$catatanAman = mysqli_real_escape_string($koneksi, $catatan);

// =====================================
// MENYIMPAN FILE BUKTI PEMBAYARAN
// =====================================

$folderUpload = __DIR__ . '/uploads/bukti_pembayaran/';
$pathBukti = null;

if ($buktiFile !== null) {

    if (!is_dir($folderUpload)) {
        mkdir($folderUpload, 0755, true);
    }

    $pathBukti = $folderUpload . $buktiFile;

    if (!move_uploaded_file($upload['tmp_name'], $pathBukti)) {
        gagalCheckout('Bukti pembayaran gagal disimpan. Silakan coba lagi.');
    }
}

$buktiSql = $buktiFile !== null
    ? "'" . mysqli_real_escape_string($koneksi, $buktiFile) . "'"
    : 'NULL';

// =====================================
// MEMULAI TRANSAKSI DATABASE
// =====================================

mysqli_begin_transaction($koneksi);

try {

    // =====================================
    // MENYIMPAN PESANAN
    // =====================================

    $query = mysqli_query($koneksi, "
        INSERT INTO pesanan
            (nama, no_hp, layanan, metode, bukti_pembayaran, catatan, total)
        VALUES
            (
                '$namaAman',
                '$hpAman',
                '$layananAman',
                '$metodeAman',
                $buktiSql,
                '$catatanAman',
                $total
            )
    ");

    if (!$query) {
        throw new Exception('Gagal menyimpan pesanan.');
    }

    $idPesanan = mysqli_insert_id($koneksi);

    // =====================================
    // MENYIMPAN DETAIL PESANAN
    // =====================================

    foreach ($items as $item) {

        $idBarang = (int) $item['id'];
        $harga = (int) $item['harga'];
        $jumlah = (int) $item['jumlah'];

        $query = mysqli_query($koneksi, "
            INSERT INTO detail_pesanan
                (id_pesanan, id_barang, harga, jumlah)
            VALUES
                ($idPesanan, $idBarang, $harga, $jumlah)
        ");

        if (!$query) {
            throw new Exception('Gagal menyimpan detail pesanan.');
        }

        // =====================================
        // MENGURANGI STOK BARANG
        // =====================================

        $query = mysqli_query($koneksi, "
            UPDATE barang
            SET stok = stok - $jumlah
            WHERE id_barang = $idBarang
            AND stok >= $jumlah
        ");

        if (!$query || mysqli_affected_rows($koneksi) !== 1) {
            throw new Exception('Stok barang tidak mencukupi.');
        }
    }

    // =====================================
    // MENYELESAIKAN TRANSAKSI
    // =====================================

    mysqli_commit($koneksi);

    date_default_timezone_set('Asia/Jakarta');

    $_SESSION['pesanan_terakhir'] = [
        'id' => $idPesanan,
        'total' => $total,
        'items' => $items,
        'nama' => $nama,
        'no_hp' => $hp,
        'layanan' => $layanan,
        'metode' => $metode,
        'catatan' => $catatan,
        'tanggal' => date('d-m-Y H:i')
    ];

    unset($_SESSION['keranjang']);

    require_once __DIR__ . '/keranjang_db.php';
    simpan_keranjang($koneksi);
    unset($_SESSION['checkout_form']);
    unset($_SESSION['checkout_error']);

    header('Location: checkout.php?sukses=1');
    exit;

} catch (Exception $e) {

    mysqli_rollback($koneksi);

    if ($pathBukti !== null && is_file($pathBukti)) {
        unlink($pathBukti);
    }

    $_SESSION['checkout_error'] =
        'Pesanan gagal diproses. Silakan coba kembali.';

    header('Location: checkout.php');
    exit;
}