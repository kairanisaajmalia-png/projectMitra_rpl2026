<?php

// =====================================
// PROSES EDIT PRODUK (POST)
// =====================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $kembali = 'kelola_produk.php' . kueri_aman((string) ($_POST['kembali'] ?? ''));

    wajib_post($kembali);

    try {

        $idBarang = (int) ($_POST['id_barang'] ?? 0);
        $p = data_produk_dari_post($koneksi);

        $stmt = $koneksi->prepare("SELECT gambar FROM barang WHERE id_barang = ?");
        $stmt->bind_param('i', $idBarang);
        $stmt->execute();
        $lama = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$lama) {
            throw new RuntimeException('Produk tidak ditemukan.');
        }

        $gambarBaru = simpan_gambar($_FILES['gambar'] ?? []);
        $gambar = $gambarBaru ?? $lama['gambar'];

        // tombol sampah diklik dan tidak ada foto baru
        if ($gambarBaru === null && ($_POST['hapus_foto'] ?? '') === '1') {
            $gambar = null;
        }

        $stmt = $koneksi->prepare("
            UPDATE barang
            SET id_kategori = ?, id_merek = ?, nama_produk = ?,
                harga = ?, stok = ?, gambar = ?
            WHERE id_barang = ?
        ");
        $stmt->bind_param(
            'iisiisi',
            $p['id_kategori'], $p['id_merek'], $p['nama'],
            $p['harga'], $p['stok'], $gambar, $idBarang
        );
        $stmt->execute();
        $stmt->close();

        if ($gambar !== $lama['gambar']) {
            hapus_gambar($lama['gambar']);
        }

        set_pesan('success', 'Produk berhasil diperbarui.');

    } catch (mysqli_sql_exception $e) {

        // harus lebih dulu, karena mysqli_sql_exception turunan RuntimeException
        set_pesan('danger', 'Terjadi kesalahan pada database.');

    } catch (RuntimeException $e) {

        set_pesan('danger', $e->getMessage());
    }

    alihkan($kembali);
}