<?php

// =====================================
// FUNGSI BERSAMA UNTUK HALAMAN KATALOG ADMIN
// Dipakai oleh: katalog.php, proses_merek.php, kelola_produk.php,
//               tambah_produk.php, hapus_produk.php
// =====================================

require_once __DIR__ . '/../koneksi.php';
require_once __DIR__ . '/../auth.php';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// =====================================
// HAK AKSES (hanya admin dan owner)
// =====================================

function wajib_admin(): void
{
    if (punya_akses('kelola_katalog')) {
        return;
    }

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

// Semua file yang memuat fungsi_katalog.php otomatis terlindungi
wajib_admin();

// =====================================
// PESAN, PENGALIHAN, DAN VALIDASI REQUEST
// =====================================

function set_pesan(string $tipe, string $teks): void
{
    $_SESSION['pesan'] = [
        'tipe' => $tipe,
        'teks' => $teks,
    ];
}

function alihkan(string $url): void
{
    header('Location: ' . $url);
    exit;
}

// Handler harus POST dengan token CSRF yang valid
function wajib_post(string $tujuan): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        alihkan($tujuan);
    }

    if (!csrf_valid()) {
        set_pesan('danger', 'Sesi tidak valid. Silakan coba lagi.');
        alihkan($tujuan);
    }
}

// Menyaring query string supaya hanya parameter katalog yang dipakai.
// $ganti dipakai untuk menimpa / menambah parameter tertentu.
function kueri_aman(string $qs, array $ganti = []): string
{
    parse_str($qs, $data);

    $boleh = ['id_merek', 'kategori', 'cari', 'cari_produk', 'urut'];
    $hasil = [];

    foreach ($boleh as $kunci) {
        if (isset($data[$kunci]) && is_string($data[$kunci]) && $data[$kunci] !== '') {
            $hasil[$kunci] = $data[$kunci];
        }
    }

    $hasil = array_merge($hasil, $ganti);

    return $hasil ? '?' . http_build_query($hasil) : '';
}

function angka_valid($nilai): ?int
{
    $angka = filter_var($nilai, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 0, 'max_range' => 2000000000],
    ]);

    return $angka === false ? null : $angka;
}

// =====================================
// DATA PRODUK DARI FORM (tambah & edit)
// =====================================

function data_produk_dari_post(mysqli $koneksi): array
{
    $nama    = trim($_POST['nama_produk'] ?? '');
    $idMerek = (int) ($_POST['id_merek'] ?? 0);
    $harga   = angka_valid($_POST['harga'] ?? '');
    $stok    = angka_valid($_POST['stok'] ?? '');

    if ($nama === '' || mb_strlen($nama) > 150) {
        throw new RuntimeException('Nama produk wajib diisi (maksimal 150 karakter).');
    }

    if ($harga === null || $stok === null) {
        throw new RuntimeException('Harga dan stok harus berupa angka bulat, 0 atau lebih.');
    }

    // Kategori mengikuti merek yang dipilih
    $stmt = $koneksi->prepare("SELECT id_kategori FROM merek WHERE id_merek = ?");
    $stmt->bind_param('i', $idMerek);
    $stmt->execute();
    $merek = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$merek) {
        throw new RuntimeException('Merek tidak valid.');
    }

    return [
        'nama'        => $nama,
        'id_merek'    => $idMerek,
        'id_kategori' => (int) $merek['id_kategori'],
        'harga'       => $harga,
        'stok'        => $stok,
    ];
}

// Pilihan <option> merek yang dikelompokkan per kategori
function opsi_merek(mysqli $koneksi, int $dipilih = 0): string
{
    $hasil = mysqli_query($koneksi, "
        SELECT merek.id_merek, merek.nama_merek, kategori.nama_kategori
        FROM merek
        INNER JOIN kategori ON merek.id_kategori = kategori.id_kategori
        ORDER BY kategori.nama_kategori ASC, merek.nama_merek ASC
    ");

    $html = '<option value="">Pilih merek...</option>';
    $kategoriSebelumnya = null;

    while ($m = mysqli_fetch_assoc($hasil)) {

        if ($kategoriSebelumnya !== $m['nama_kategori']) {

            if ($kategoriSebelumnya !== null) {
                $html .= '</optgroup>';
            }

            $html .= '<optgroup label="' . htmlspecialchars($m['nama_kategori']) . '">';
            $kategoriSebelumnya = $m['nama_kategori'];
        }

        $pilih = (int) $m['id_merek'] === $dipilih ? ' selected' : '';

        $html .= '<option value="' . (int) $m['id_merek'] . '"' . $pilih . '>'
            . htmlspecialchars($m['nama_merek']) . '</option>';
    }

    if ($kategoriSebelumnya !== null) {
        $html .= '</optgroup>';
    }

    return $html;
}

// =====================================
// FOTO PRODUK
// =====================================

// Menyimpan foto produk. Mengembalikan "produk/namafile.ext" atau null jika tidak ada file.
function simpan_gambar(array $f, string $jenis = 'produk'): ?string
{
    $error = $f['error'] ?? UPLOAD_ERR_NO_FILE;

    if ($error === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($error !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Foto gagal diunggah. Coba lagi.');
    }

    if ($f['size'] > 2 * 1024 * 1024) {
        throw new RuntimeException('Ukuran foto maksimal 2 MB.');
    }

    $info = @getimagesize($f['tmp_name']);
    $boleh = [
        IMAGETYPE_JPEG => 'jpg',
        IMAGETYPE_PNG  => 'png',
        IMAGETYPE_WEBP => 'webp',
    ];

    if (!$info || !isset($boleh[$info[2]])) {
        throw new RuntimeException('Format foto harus JPG, PNG, atau WEBP.');
    }

    $folder = __DIR__ . '/../assets/' . $jenis;

    if (!is_dir($folder) && !mkdir($folder, 0775, true)) {
        throw new RuntimeException('Folder foto produk tidak bisa dibuat.');
    }

    $nama = bin2hex(random_bytes(8)) . '.' . $boleh[$info[2]];

    if (!move_uploaded_file($f['tmp_name'], $folder . '/' . $nama)) {
        throw new RuntimeException('Foto gagal disimpan.');
    }

    return $jenis . '/' . $nama;
}

// Menghapus foto lama (hanya yang berada di assets/produk)
function hapus_gambar(?string $path): void
{
    if (!$path) {
        return;
    }

    // hanya boleh menghapus file di folder foto produk atau logo merek
    $folder = dirname($path);

    if ($folder !== 'produk' && $folder !== 'merekLogo') {
        return;
    }

    $file = __DIR__ . '/../assets/' . $folder . '/' . basename($path);

    if (is_file($file)) {
        @unlink($file);
    }
}