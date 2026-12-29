<?php

// =====================================
// PROSES MEREK: tambah, edit, hapus
// Dipanggil dari katalog.php (metode POST)
// =====================================

require_once __DIR__ . '/fungsi_katalog.php';

$kembali = 'katalog.php' . kueri_aman((string) ($_POST['kembali'] ?? ''));

wajib_post($kembali);

$aksi = $_POST['aksi'] ?? '';

try {

    // ---------- TAMBAH & EDIT ----------
    if ($aksi === 'tambah' || $aksi === 'edit') {

        $idMerek    = (int) ($_POST['id_merek'] ?? 0);
        $nama       = trim($_POST['nama_merek'] ?? '');
        $idKategori = (int) ($_POST['id_kategori'] ?? 0);

        if ($nama === '' || mb_strlen($nama) > 100) {
            throw new RuntimeException('Nama merek wajib diisi (maksimal 100 karakter).');
        }

        // Kategori harus ada
        $stmt = $koneksi->prepare("SELECT id_kategori FROM kategori WHERE id_kategori = ?");
        $stmt->bind_param('i', $idKategori);
        $stmt->execute();
        $kategori = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$kategori) {
            throw new RuntimeException('Kategori tidak valid.');
        }

        // Nama merek tidak boleh kembar
        $stmt = $koneksi->prepare("
            SELECT id_merek FROM merek
            WHERE LOWER(nama_merek) = LOWER(?) AND id_merek <> ?
        ");
        $stmt->bind_param('si', $nama, $idMerek);
        $stmt->execute();
        $kembar = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($kembar) {
            throw new RuntimeException('Merek "' . $nama . '" sudah ada.');
        }

        if ($aksi === 'tambah') {

            $logo = simpan_gambar($_FILES['logo'] ?? [], 'merekLogo');

            $stmt = $koneksi->prepare("INSERT INTO merek (id_kategori, nama_merek, logo) VALUES (?, ?, ?)");
            $stmt->bind_param('iss', $idKategori, $nama, $logo);
            $stmt->execute();
            $stmt->close();

            set_pesan('success', 'Merek berhasil ditambahkan.');

        } else {

            $stmt = $koneksi->prepare("SELECT logo FROM merek WHERE id_merek = ?");
            $stmt->bind_param('i', $idMerek);
            $stmt->execute();
            $ada = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if (!$ada) {
                throw new RuntimeException('Merek tidak ditemukan.');
            }

            $logo = $ada['logo'];
            $logoBaru = simpan_gambar($_FILES['logo'] ?? [], 'merekLogo');

            if ($logoBaru !== null) {
                $logo = $logoBaru;
            } elseif (($_POST['hapus_logo'] ?? '') === '1') {
                $logo = '';
            }

            // Kategori produk selalu mengikuti merek, jadi keduanya diubah bersamaan
            $koneksi->begin_transaction();

            try {

                $stmt = $koneksi->prepare("
                    UPDATE merek SET id_kategori = ?, nama_merek = ?, logo = ? WHERE id_merek = ?
                ");
                $stmt->bind_param('issi', $idKategori, $nama, $logo, $idMerek);
                $stmt->execute();
                $stmt->close();

                $stmt = $koneksi->prepare("
                    UPDATE barang SET id_kategori = ? WHERE id_merek = ?
                ");
                $stmt->bind_param('ii', $idKategori, $idMerek);
                $stmt->execute();
                $stmt->close();

                $koneksi->commit();

            } catch (Throwable $e) {

                $koneksi->rollback();
                throw $e;
            }

            // buang file logo lama kalau sudah diganti atau dihapus
            if ($logo !== $ada['logo']) {
                hapus_gambar($ada['logo']);
            }

            set_pesan('success', 'Merek berhasil diperbarui.');
        }

    // ---------- HAPUS ----------
    } elseif ($aksi === 'hapus') {

        $idMerek = (int) ($_POST['id_merek'] ?? 0);

        $stmt = $koneksi->prepare("SELECT nama_merek, logo FROM merek WHERE id_merek = ?");
        $stmt->bind_param('i', $idMerek);
        $stmt->execute();
        $merek = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$merek) {
            throw new RuntimeException('Merek tidak ditemukan.');
        }

        // Merek yang masih punya produk tidak boleh dihapus
        $stmt = $koneksi->prepare("SELECT COUNT(*) AS jumlah FROM barang WHERE id_merek = ?");
        $stmt->bind_param('i', $idMerek);
        $stmt->execute();
        $jumlah = (int) $stmt->get_result()->fetch_assoc()['jumlah'];
        $stmt->close();

        if ($jumlah > 0) {
            throw new RuntimeException(
                'Merek ' . $merek['nama_merek'] . ' tidak bisa dihapus karena masih memiliki '
                . $jumlah . ' produk. Hapus produknya terlebih dahulu lewat Kelola Produk.'
            );
        }

        $stmt = $koneksi->prepare("DELETE FROM merek WHERE id_merek = ?");
        $stmt->bind_param('i', $idMerek);
        $stmt->execute();
        $stmt->close();

        hapus_gambar($merek['logo']);

        set_pesan('success', 'Merek ' . $merek['nama_merek'] . ' berhasil dihapus.');
    }

} catch (mysqli_sql_exception $e) {

    // harus lebih dulu, karena mysqli_sql_exception turunan RuntimeException
    set_pesan('danger', 'Terjadi kesalahan pada database.');

} catch (RuntimeException $e) {

    set_pesan('danger', $e->getMessage());
}

alihkan($kembali);