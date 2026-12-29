<?php
require_once __DIR__ . '/auth.php';

if (!sudah_login()) {
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'] ?? '';
    header('Location: login.php');
    exit;
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require 'koneksi.php';

// =====================================
// HAK AKSES
// =====================================

if (!sudah_login()) {
    header('Location: login.php');
    exit;
}


// =====================================
// PENGATURAN HEADER
// =====================================

$judul_halaman = 'Katalog Produk';
$menu_aktif = 'katalog';


require __DIR__ . '/katalog/katalog_data.php';

// =====================================
// CSS HALAMAN
// =====================================

$css_halaman = 'style/katalog.css';


// =====================================
// HEADER WEBSITE
// =====================================

require __DIR__ . '/assets/layout/header.php';

?>



<div class="container">

    <!-- JUDUL KATALOG -->
    <h1 class="judul-katalog">
        KATALOG PRODUK
    </h1>


    <?php require __DIR__ . '/katalog/katalog_filter.php'; ?>


    <?php if ($idMerekDipilih == '') { ?>


        <?php require __DIR__ . '/katalog/katalog_merek.php'; ?>


    <?php } else { ?>


        <?php require __DIR__ . '/katalog/katalog_produk.php'; ?>


    <?php } ?>

</div>


<!-- JAVASCRIPT TERPISAH -->

<script src="js/katalog.js"></script>


<?php

// FOOTER WEBSITE
require __DIR__ . '/assets/layout/footer.php';

?>