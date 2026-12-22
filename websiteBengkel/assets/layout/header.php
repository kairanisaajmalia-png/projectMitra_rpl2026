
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
                       class="logout-button"
                       onclick="return confirm('Yakin ingin logout?')">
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
