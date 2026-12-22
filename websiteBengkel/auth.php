
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// =====================================
// HAK AKSES
// =====================================

const AKSES = [
    'katalog'           => ['tamu', 'admin', 'pelanggan'],
    'info_toko'         => ['tamu', 'admin', 'pelanggan'],

    'keranjang'         => ['pelanggan'],
    'transaksi'         => ['pelanggan'],

    'kelola_katalog'    => ['admin'],
    'kelola_info_toko'  => ['admin'],

    'kelola_harga'      => [],
    'riwayat_transaksi' => [],
    'rekap_penjualan'   => [],
];

// =====================================
// ROLE PENGGUNA
// =====================================

function role_sekarang(): string
{
    return $_SESSION['role'] ?? 'tamu';
}

// =====================================
// STATUS LOGIN
// =====================================

function sudah_login(): bool
{
    return isset($_SESSION['id_user'], $_SESSION['role']);
}

// =====================================
// CEK HAK AKSES
// =====================================

function punya_akses(string $fitur): bool
{
    $role = role_sekarang();

    if ($role === 'owner') {
        return true;
    }

    return in_array($role, AKSES[$fitur] ?? [], true);
}

// =====================================
// WAJIB AKSES
// =====================================

function wajib_akses(string $fitur): void
{
    if (!punya_akses($fitur)) {

        if (!sudah_login()) {
            $_SESSION['redirect_after_login'] =
                $_SERVER['REQUEST_URI'] ?? '';

            header('Location: login.php');
            exit;
        }

        http_response_code(403);

        echo "<h3>403 - Anda tidak memiliki akses ke halaman ini.</h3>";
        echo "<a href='" .
            htmlspecialchars(halaman_awal(role_sekarang())) .
            "'>Kembali</a>";

        exit;
    }
}

// =====================================
// HALAMAN AWAL BERDASARKAN ROLE
// =====================================

function halaman_awal(string $role): string
{
    switch ($role) {
        case 'owner':
            return 'landing.php';

        case 'admin':
            return 'landing.php';

        case 'pelanggan':
            return 'landing.php';

        default:
            return 'katalog.php';
    }
}

// =====================================
// TOKEN CSRF
// =====================================

function csrf_token(): string
{
    if (
        !isset($_SESSION['csrf']) ||
        !is_string($_SESSION['csrf'])
    ) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf'];
}

// =====================================
// VALIDASI CSRF
// =====================================

function csrf_valid(): bool
{
    $sessionToken = $_SESSION['csrf'] ?? '';
    $postToken = $_POST['csrf'] ?? '';

    if (
        !is_string($sessionToken) ||
        !is_string($postToken) ||
        $sessionToken === '' ||
        $postToken === ''
    ) {
        return false;
    }

    return hash_equals($sessionToken, $postToken);
}

