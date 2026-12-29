<?php
require_once __DIR__ . '/auth.php';

if (!sudah_login()) {
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'] ?? '';
    header('Location: login.php');
    exit;
}

require 'koneksi.php';

$judul_halaman = 'Landing';
$menu_aktif = 'landing';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Beranda | ZIO MOTOR</title>

    <link rel="stylesheet" href="style/landing.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
</head>

<body>

    <?php
    require __DIR__ . '/assets/layout/header.php';
    ?>

    <!-- BAGIAN UTAMA -->
    <main class="landing-content">

        <!-- WELCOME SECTION -->
        <section class="welcome-section">

            <p class="welcome-label">
                SELAMAT DATANG DI
            </p>

            <h1>
                WEBSITE <span>ZIO MOTOR</span>
            </h1>

            <p class="welcome-description">
                Solusi kebutuhan perawatan kendaraan Anda.
            </p>

        </section>

        <!-- LOGO BENGKEL -->
        <section class="workshop-section">

            <div class="logo-container">

                <img
                    src="assets/logoTransparan.png"
                    alt="Logo ZIO MOTOR"
                    class="logo-image"
                >

                <p class="logo-caption">
                    Melayani dengan Profesional Sejak 1999
                </p>

            </div>

        </section>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <?php
    require __DIR__ . '/assets/layout/footer.php';
    ?>

</body>
</html>