<?php
// Menyimpan dan memuat keranjang pelanggan di database

function simpan_keranjang(mysqli $koneksi): void
{
    $idUser = (int) ($_SESSION['id_user'] ?? 0);
    if ($idUser <= 0) {
        return;
    }

    try {
        mysqli_begin_transaction($koneksi);

        // Ganti isi lama dengan isi keranjang saat ini
        $ok = mysqli_query($koneksi, "DELETE FROM keranjang WHERE id_user = $idUser");

        foreach ($_SESSION['keranjang'] ?? [] as $idBarang => $item) {
            $idBarang = (int) $idBarang;
            $jumlah = (int) $item['jumlah'];
            $ok = $ok && mysqli_query($koneksi, "
                INSERT INTO keranjang (id_user, id_barang, jumlah)
                VALUES ($idUser, $idBarang, $jumlah)
            ");
        }

        if ($ok) {
            mysqli_commit($koneksi);
        } else {
            mysqli_rollback($koneksi);
            error_log('Gagal menyimpan keranjang: ' . mysqli_error($koneksi));
        }
    } catch (Throwable $e) {
        mysqli_rollback($koneksi);
        error_log('Gagal menyimpan keranjang: ' . $e->getMessage());
    }
}

function muat_keranjang(mysqli $koneksi): void
{
    $idUser = (int) ($_SESSION['id_user'] ?? 0);
    $_SESSION['keranjang'] = [];

    $hasil = mysqli_query($koneksi, "
        SELECT k.id_barang, k.jumlah, b.nama_produk, b.harga
        FROM keranjang k
        JOIN barang b ON b.id_barang = k.id_barang
        WHERE k.id_user = $idUser
    ");

    while ($hasil && ($baris = mysqli_fetch_assoc($hasil))) {
        $_SESSION['keranjang'][(int) $baris['id_barang']] = [
            'id_barang'   => (int) $baris['id_barang'],
            'nama_produk' => $baris['nama_produk'],
            'harga'       => $baris['harga'],
            'jumlah'      => (int) $baris['jumlah']
        ];
    }
}
