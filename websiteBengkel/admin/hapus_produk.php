<?php

// =====================================
// HAPUS PRODUK
// Dipanggil dari popup konfirmasi di kelola_produk.php (metode POST)
// =====================================

require_once __DIR__ . '/fungsi_katalog.php';

$kembali = 'kelola_produk.php' . kueri_aman((string) ($_POST['kembali'] ?? ''));

wajib_post($kembali);

try {

    $idBarang = (int) ($_POST['id_barang'] ?? 0);

    $stmt = $koneksi->prepare("SELECT gambar FROM barang WHERE id_barang = ?");
    $stmt->bind_param('i', $idBarang);
    $stmt->execute();
    $lama = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$lama) {
        throw new RuntimeException('Produk tidak ditemukan.');
    }

    $stmt = $koneksi->prepare("DELETE FROM barang WHERE id_barang = ?");
    $stmt->bind_param('i', $idBarang);
    $stmt->execute();
    $stmt->close();

    hapus_gambar($lama['gambar']);

    set_pesan('success', 'Produk berhasil dihapus.');

} catch (mysqli_sql_exception $e) {

    // harus lebih dulu, karena mysqli_sql_exception turunan RuntimeException
    set_pesan('danger', 'Terjadi kesalahan pada database.');

} catch (RuntimeException $e) {

    set_pesan('danger', $e->getMessage());
}

alihkan($kembali);