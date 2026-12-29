<?php

require_once __DIR__ . '/../koneksi.php';
require_once __DIR__ . '/../auth.php';

// Hanya admin (dan owner) yang boleh membuka halaman ini
if (!punya_akses('kelola_info_toko')) {

    if (!sudah_login()) {
        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'] ?? '';
        header('Location: ../login.php');
        exit;
    }

    http_response_code(403);
    echo "<h3>403 - Anda tidak memiliki akses ke halaman ini.</h3>";
    echo "<a href='../landing.php'>Kembali</a>";
    exit;
}

// =====================================
// FUNGSI PESAN NOTIFIKASI
// =====================================

function set_pesan(string $tipe, string $teks): void
{
    $_SESSION['pesan'] = [
        'tipe' => $tipe,
        'teks' => $teks,
    ];
}

// =====================================
// PROSES TAMBAH, EDIT & HAPUS
// =====================================

// File ini hanya menerima kiriman formulir
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: informasi.php');
    exit;
}

if (!csrf_valid()) {

    set_pesan('danger', 'Sesi tidak valid. Silakan coba lagi.');
    header('Location: informasi.php');
    exit;
}

$aksi = $_POST['aksi'] ?? '';

$id = (int) ($_POST['id_info'] ?? 0);
$tujuan = 'informasi.php';

try {

    // ---------- TAMBAH & EDIT ----------
    if ($aksi === 'tambah' || $aksi === 'edit') {

        // Kalau tambah gagal, kembali ke formulir dan isiannya tetap ada
        if ($aksi === 'tambah') {
            $tujuan = 'tambah_informasi.php';
            $_SESSION['isian_info'] = $_POST;
        }

        $alamat = trim($_POST['alamat'] ?? '');
        $jam    = trim($_POST['jam_operasional'] ?? '');
        $layanan = trim($_POST['layanan'] ?? '');
        $kontak = trim($_POST['kontak'] ?? '');
        $peta   = trim($_POST['peta'] ?? '');

        if (
            $alamat === '' || $jam === '' ||
            $layanan === '' || $kontak === '' || $peta === ''
        ) {
            set_pesan('danger', 'Semua kolom wajib diisi.');
        } elseif (!preg_match('/^[0-9+\-\s()]{8,20}$/', $kontak)) {
            set_pesan('danger', 'Nomor kontak tidak valid.');
        } elseif (!preg_match('/^-?\d+(\.\d+)?\s*,\s*-?\d+(\.\d+)?$/', $peta)) {
            set_pesan('danger', 'Format koordinat salah. Contoh: -0.8296,100.3528');
        } else {

            // Rapikan koordinat: "lat,lng"
            $peta = preg_replace('/\s*,\s*/', ',', $peta);

            // Lokasi tidak boleh sama dengan bengkel lain (selisih sekitar 10 meter)
            [$lat, $lng] = array_map('floatval', explode(',', $peta));
            $idSendiri = $aksi === 'edit' ? $id : 0;
            $lain = $koneksi->prepare("SELECT peta FROM informasi_bengkel WHERE id_info <> ?");
            $lain->bind_param('i', $idSendiri);
            $lain->execute();

            foreach ($lain->get_result()->fetch_all(MYSQLI_ASSOC) as $baris) {
                $titik = array_map('floatval', explode(',', $baris['peta'] ?? ''));

                if (count($titik) === 2
                    && abs($titik[0] - $lat) < 0.0001
                    && abs($titik[1] - $lng) < 0.0001) {
                    set_pesan('danger', 'Koordinat sama dengan bengkel lain. Cabang harus di lokasi berbeda.');
                    header('Location: ' . $tujuan);
                    exit;
                }
            }

            if ($aksi === 'edit') {
                $stmt = $koneksi->prepare("
                    UPDATE informasi_bengkel
                    SET alamat = ?, jam_operasional = ?, layanan = ?,
                        kontak = ?, peta = ?
                    WHERE id_info = ?
                ");
                $stmt->bind_param('sssssi', $alamat, $jam, $layanan, $kontak, $peta, $id);
            } else {
                $stmt = $koneksi->prepare("
                    INSERT INTO informasi_bengkel
                        (alamat, jam_operasional, layanan, kontak, peta)
                    VALUES (?, ?, ?, ?, ?)
                ");
                $stmt->bind_param('sssss', $alamat, $jam, $layanan, $kontak, $peta);
            }

            $stmt->execute();
            $stmt->close();

            set_pesan('success', 'Informasi bengkel berhasil disimpan.');
            unset($_SESSION['isian_info']);
            $tujuan = 'informasi.php';
        }

    // ---------- HAPUS ----------
    } elseif ($aksi === 'hapus') {

        $stmt = $koneksi->prepare("DELETE FROM informasi_bengkel WHERE id_info = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $stmt->close();

        set_pesan('success', 'Informasi bengkel berhasil dihapus.');
    }

} catch (mysqli_sql_exception $e) {

    set_pesan('danger', 'Terjadi kesalahan pada database.');
}

header('Location: ' . $tujuan);
exit;
