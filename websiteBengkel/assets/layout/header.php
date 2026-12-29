<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$judul_halaman = $judul_halaman ?? 'sistembengkel_db';
$menu_aktif = $menu_aktif ?? '';


// =====================================
// JUMLAH KERANJANG
// =====================================

$jumlahKeranjang = 0;

if (isset($_SESSION['keranjang'])) {
    foreach ($_SESSION['keranjang'] as $item) {
        $jumlahKeranjang += (int) $item['jumlah'];
    }
}
?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= htmlspecialchars($judul_halaman) ?> | ZIO MOTOR</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">

    <link rel="stylesheet" href="style/header.css">

    <?php if (!empty($css_halaman)) : ?>
        <link rel="stylesheet" href="<?= htmlspecialchars($css_halaman) ?>">
    <?php endif; ?>

    <?php if (!empty($fontawesome)) : ?>
        <link rel="stylesheet"
            href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <?php endif; ?>
</head>

<body>

    <!-- FLOATING NAVIGATION -->
    <header class="main-header">

        <nav class="floating-navbar">

            <!-- BRAND -->
            <a href="landing.php" class="navbar-brand-custom">
                ZIO <span>MOTOR</span>
            </a>

            <!-- MENU -->
            <div class="navbar-menu">

                <a href="landing.php"
                   class="nav-link-custom <?= $menu_aktif == 'landing' ? 'active' : '' ?>">
                    Dashboard
                </a>

                <a href="informasi.php"
                   class="nav-link-custom <?= $menu_aktif == 'informasi' ? 'active' : '' ?>">
                    Informasi Bengkel
                </a>

                <a href="katalog.php"
                   class="nav-link-custom <?= $menu_aktif == 'katalog' ? 'active' : '' ?>">
                    Katalog Produk
                </a>

                <!-- KERANJANG -->
                <a href="keranjang.php"
                   class="nav-link-custom nav-keranjang"
                   title="Keranjang Belanja"
                   aria-label="Keranjang Belanja">

                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="23"
                        height="23"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <circle cx="9" cy="21" r="1"></circle>
                        <circle cx="20" cy="21" r="1"></circle>
                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                    </svg>

                    <span class="cart-count">
                        <?= $jumlahKeranjang ?>
                    </span>

                </a>

            </div>

            <!-- USER & LOGOUT -->
            <div class="navbar-user">

                <?php if (isset($_SESSION['user'])) : ?>

                    <span class="user-greeting">
                        Halo,
                        <b><?= htmlspecialchars($_SESSION['user']['name'] ?? '') ?></b>
                        <span class="user-role">
                            <?= htmlspecialchars($_SESSION['user']['role'] ?? '') ?>
                        </span>
                    </span>

                    <a href="logout.php"
                       class="logout-button">
                        Logout
                    </a>

                <?php else : ?>

                    <a href="logout.php" class="logout-button">
                        Logout
                    </a>

                <?php endif; ?>

            </div>

        </nav>

    </header>

    <!-- GAYA POPUP LOGOUT -->
    <style>
    /* =====================================
       POPUP KONFIRMASI LOGOUT
    ===================================== */

    .logout-overlay {
        position: fixed;
        inset: 0;

        display: flex;
        align-items: center;
        justify-content: center;

        padding: 20px;

        background: rgba(24, 44, 69, 0.45);

        opacity: 0;
        visibility: hidden;

        transition: 0.25s;

        z-index: 9999;
    }

    .logout-overlay.aktif {
        opacity: 1;
        visibility: visible;
    }

    .logout-box {
        width: 100%;
        max-width: 380px;

        padding: 30px 25px;

        background: #fff;
        border-radius: 15px;

        text-align: center;

        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);

        transform: translateY(15px);
        transition: 0.25s;
    }

    .logout-overlay.aktif .logout-box {
        transform: translateY(0);
    }

    .logout-icon {
        width: 60px;
        height: 60px;

        display: flex;
        align-items: center;
        justify-content: center;

        margin: 0 auto 18px;

        border-radius: 50%;

        background: #fff0f0;
        color: #dc3545;
    }

    .logout-box h3 {
        font-size: 20px;
        font-weight: 500;

        color: #24558b;

        margin: 0 0 10px;
    }

    .logout-box p {
        color: #718096;

        font-size: 13px;
        line-height: 1.6;

        margin: 0;
    }

    .logout-actions {
        display: flex;
        gap: 12px;

        margin-top: 25px;
    }

    .logout-batal,
    .logout-konfirmasi {
        flex: 1;

        display: flex;
        align-items: center;
        justify-content: center;

        padding: 12px 10px;

        border: none;
        border-radius: 8px;

        font-size: 13px;
        font-weight: 600;
        font-family: inherit;
        text-decoration: none;

        cursor: pointer;

        transition: 0.2s;
    }

    .logout-batal {
        background: #edf1f5;
        color: #52677e;
    }

    .logout-batal:hover {
        background: #dfe5eb;
    }

    .logout-konfirmasi {
        background: #dc3545;
        color: #fff;
    }

    .logout-konfirmasi:hover {
        background: #bd2534;
        color: #fff;
    }

    @media (max-width: 600px) {

        .logout-box {
            max-width: 340px;
            padding: 25px 20px;
        }

        .logout-box h3 {
            font-size: 18px;
        }

    }
    </style>

    <!-- POPUP KONFIRMASI LOGOUT -->
    <div class="logout-overlay" id="popupLogout">

        <div class="logout-box">

            <div class="logout-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                    <polyline points="16 17 21 12 16 7"></polyline>
                    <line x1="21" y1="12" x2="9" y2="12"></line>
                </svg>
            </div>

            <h3>Logout?</h3>

            <p>Apakah kamu yakin ingin keluar dari akun ini?</p>

            <div class="logout-actions">
                <button type="button" class="logout-batal" id="btnBatalLogout">Batal</button>
                <a href="logout.php" class="logout-konfirmasi">Ya, Logout</a>
            </div>

        </div>

    </div>

    <script>
        // Popup konfirmasi logout
        document.addEventListener('DOMContentLoaded', function () {
            const popup = document.getElementById('popupLogout');

            function tutup() {
                popup.classList.remove('aktif');
            }

            document.querySelectorAll('.main-header .logout-button').forEach(function (tombol) {
                tombol.addEventListener('click', function (e) {
                    e.preventDefault();
                    popup.classList.add('aktif');
                });
            });

            document.getElementById('btnBatalLogout').addEventListener('click', tutup);

            popup.addEventListener('click', function (e) {
                if (e.target === popup) tutup();
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') tutup();
            });
        });
    </script>

    <!-- NOTIFIKASI SESSION -->
    <div class="container notification-container">

        <?php if (isset($_SESSION['pesan'])) : ?>

            <div class="alert alert-<?= htmlspecialchars($_SESSION['pesan']['tipe']) ?> alert-dismissible fade show">

                <?= htmlspecialchars($_SESSION['pesan']['teks']) ?>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert">
                </button>

            </div>

            <?php unset($_SESSION['pesan']); ?>

        <?php endif; ?>

    </div>