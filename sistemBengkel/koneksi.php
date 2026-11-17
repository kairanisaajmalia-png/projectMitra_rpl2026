<?php
// ===== FILE KONEKSI DATABASE (VERSI BARU) =====
// Letakkan di: /sistemBengkel/bengkel/koneksi.php
// Dipanggil di semua halaman dengan: require '../koneksi.php';  (dari folder admin/)

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ----- Pengaturan database (sesuaikan dengan XAMPP / Laragon) -----
$host    = "localhost";
$user    = "root";
$pass    = "";
$nama_db = "bengkel_db";

$koneksi = mysqli_connect($host, $user, $pass, $nama_db);
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
mysqli_set_charset($koneksi, 'utf8mb4');

// ----- Konstanta -----
define('NAMA_BENGKEL', 'ZIO MOTOR');
define('BASE_URL', '/sistemBengkel/bengkel/');

// Kalau true, pesan "Akses ditolak" juga menampilkan role yang terbaca dan isi session.
// Setelah semuanya beres, ubah menjadi false.
define('DEBUG_AKSES', true);


// ===== FUNGSI BANTU =====
// (dibungkus function_exists supaya tidak error "Cannot redeclare" kalau ada duplikat)

if (!function_exists('rupiah')) {
    // 70000 -> Rp 70.000
    function rupiah($angka) {
        return "Rp " . number_format((float)$angka, 0, ',', '.');
    }
}

if (!function_exists('e')) {
    // Mengamankan teks sebelum ditampilkan di HTML
    function e($teks) {
        return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('pindah')) {
    // Pindah halaman. Contoh: pindah('admin/produk.php');
    function pindah($halaman) {
        header("Location: " . BASE_URL . $halaman);
        exit;
    }
}

if (!function_exists('go')) {
    // Alias dari pindah()
    function go($halaman) {
        pindah($halaman);
    }
}

if (!function_exists('cekLogin')) {
    // Belum login -> kembali ke halaman login
    function cekLogin() {
        if (empty($_SESSION['user'])) {
            pindah('login.php');
        }
    }
}

if (!function_exists('ambilRole')) {
    // Mencari role user di beberapa tempat yang umum dipakai. Hasil: huruf kecil.
    function ambilRole() {
        $role = $_SESSION['role'] ?? '';
        $user = $_SESSION['user'] ?? '';

        if (is_array($user)) {
            foreach (['role', 'level', 'jabatan', 'peran', 'hak_akses', 'tipe', 'status'] as $key) {
                if (!empty($user[$key])) { $role = $user[$key]; break; }
            }
        } elseif (is_string($user) && $user !== '') {
            $role = $user;
        }

        if ($role === '') {
            foreach (['role', 'level', 'jabatan', 'peran', 'hak_akses'] as $key) {
                if (!empty($_SESSION[$key])) { $role = $_SESSION[$key]; break; }
            }
        }
        return strtolower(trim((string)$role));
    }
}

if (!function_exists('wajib')) {
    // Wajib login DAN role termasuk daftar. Contoh: wajib(['admin', 'owner']);
    function wajib($roles = []) {
        cekLogin();

        $role  = ambilRole();
        $boleh = array_map('strtolower', $roles);

        if (!empty($roles) && !in_array($role, $boleh, true)) {
            http_response_code(403);
            echo '<h3>Akses ditolak</h3>';
            if (DEBUG_AKSES) {
                echo '<p>Role terbaca: <b>' . e($role === '' ? '(kosong)' : $role) . '</b><br>';
                echo 'Role yang diizinkan: <b>' . e(implode(', ', $boleh)) . '</b></p>';
                echo '<pre>'; var_dump($_SESSION); echo '</pre>';
            }
            exit;
        }
    }
}

if (!function_exists('q')) {
    // Query dengan prepared statement.
    // SELECT -> array baris data. INSERT/UPDATE/DELETE -> true.
    function q($sql, $params = []) {
        global $koneksi;

        $stmt = mysqli_prepare($koneksi, $sql);
        if (!$stmt) {
            die('Query error: ' . mysqli_error($koneksi));
        }

        if ($params) {
            $tipe = str_repeat('s', count($params));
            mysqli_stmt_bind_param($stmt, $tipe, ...$params);
        }

        if (!mysqli_stmt_execute($stmt)) {
            die('Query error: ' . mysqli_stmt_error($stmt));
        }

        $hasil = mysqli_stmt_get_result($stmt);
        if ($hasil === false) {
            return true;   
        }
        return mysqli_fetch_all($hasil, MYSQLI_ASSOC);
    }
}

if (!function_exists('logo')) {
    // Logo bengkel (file ada di assets/logo/logo.*)
    function logo() {
        $file = glob(__DIR__ . '/assets/logo/logo.*');
        if ($file) {
            return '<img class="logo" alt="Logo" src="' . BASE_URL . 'assets/logo/' . basename($file[0]) . '">';
        }
        return '';
    }
}