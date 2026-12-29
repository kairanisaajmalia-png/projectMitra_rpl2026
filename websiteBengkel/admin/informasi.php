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
    echo "<h3>Anda tidak memiliki akses ke halaman ini.</h3>";
    echo "<a href='../landing.php'>Kembali</a>";
    exit;
}

// =====================================
// AMBIL DATA INFORMASI BENGKEL
// =====================================

// Data pertama (id terkecil) = bengkel utama, sisanya cabang
$query = mysqli_query($koneksi, "SELECT * FROM informasi_bengkel ORDER BY id_info");
$daftarInfo = mysqli_fetch_all($query, MYSQLI_ASSOC);

// =====================================
// TAMPILAN
// =====================================

$judul_halaman = 'Informasi Bengkel';
$menu_aktif    = 'informasi';
$css_halaman   = '../style/informasi_admin.css?v=3';
$fontawesome   = true;

require __DIR__ . '/../assets/layout/header_admin.php';

?>

<section class="information-section">

    <h1 class="judul-informasi">
        INFORMASI BENGKEL
    </h1>

    <?php if (!$daftarInfo) : ?>
        <p class="lokasi-kosong">Belum ada informasi bengkel.</p>
        <div class="baris-lokasi baris-kosong">
            <a href="tambah_informasi.php" class="add-button">
                <i class="fa-solid fa-plus"></i> Tambah Bengkel
            </a>
        </div>
    <?php endif; ?>

    <?php foreach ($daftarInfo as $i => $info) : ?>

    <?php
    $id = (int) $info['id_info'];
    $namaLokasi = $i === 0 ? 'Bengkel Utama'
        : 'Bengkel Cabang' . (count($daftarInfo) > 2 ? ' ' . $i : '');
    // Bengkel utama baru bisa dihapus kalau sudah tidak ada cabang
    $bolehHapus = $i > 0 || count($daftarInfo) === 1;
    $lokasi = explode(',', $info['peta'] ?? '');
    $latitude  = trim($lokasi[0] ?? '');
    $longitude = trim($lokasi[1] ?? '');
    $googleMaps = "https://www.google.com/maps?q={$latitude},{$longitude}&z=17&output=embed";
    ?>

    <div class="baris-lokasi">
        <h2 class="judul-lokasi"><?= $namaLokasi ?></h2>

        <?php if ($i === 0) : ?>
            <a href="tambah_informasi.php" class="add-button">
                <i class="fa-solid fa-plus"></i> Tambah Cabang
            </a>
        <?php endif; ?>
    </div>

    <div class="information-container">

        <!-- KARTU INFORMASI -->
        <div class="information-content">

            <!-- ALAMAT -->
            <div class="information-item">
                <div class="information-icon">
                    <i class="fa-solid fa-location-dot"></i>
                </div>
                <div>
                    <h3>Alamat Bengkel</h3>
                    <p><?= htmlspecialchars($info['alamat'] ?? '-') ?></p>
                </div>
            </div>

            <!-- JAM OPERASIONAL -->
            <div class="information-item">
                <div class="information-icon">
                    <i class="fa-regular fa-clock"></i>
                </div>
                <div>
                    <h3>Jam Operasional</h3>
                    <p><?= htmlspecialchars($info['jam_operasional'] ?? '-') ?></p>
                </div>
            </div>

            <!-- LAYANAN -->
            <div class="information-item">
                <div class="information-icon">
                    <i class="fa-solid fa-wrench"></i>
                </div>
                <div>
                    <h3>Layanan Bengkel</h3>
                    <p><?= htmlspecialchars($info['layanan'] ?? '-') ?></p>
                </div>
            </div>

            <!-- CONTACT PERSON + TOMBOL ADMIN -->
            <div class="information-item">

                <div class="information-icon">
                    <i class="fa-solid fa-phone"></i>
                </div>

                <div class="contact-detail">

                    <h3>Contact Person</h3>
                    <p><?= htmlspecialchars($info['kontak'] ?? '-') ?></p>

                    <div class="information-buttons">
                         <!-- EDIT -->
                        <button type="button"
                                class="edit-button"
                                data-bs-toggle="modal"
                                data-bs-target="#modalEdit<?= $id ?>">
                            <i class="fa-solid fa-pen-to-square"></i>
                            Edit
                        </button>
                         <!-- HAPUS -->
                        <?php if ($bolehHapus) : ?>
                            <a href="#hapus-lokasi-<?= $id ?>" class="delete-button">
                                <i class="fa-solid fa-trash"></i>
                                Hapus
                            </a>
                        <?php else : ?>
                            <button type="button" class="delete-button" disabled
                                    title="Hapus cabang terlebih dahulu">
                                <i class="fa-solid fa-trash"></i>
                                Hapus
                            </button>
                        <?php endif; ?>
                     </div>

                </div>

            </div>

        </div>

        <!-- GOOGLE MAPS -->
        <div class="map-container">
            <iframe
                src="<?= htmlspecialchars($googleMaps) ?>"
                width="100%"
                height="100%"
                style="border:0;"
                loading="lazy"
                allowfullscreen
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>

    </div>

    <?php require __DIR__ . '/edit_informasi.php'; ?>
    <?php require __DIR__ . '/hapus_informasi.php'; ?>

    <?php endforeach; ?>

</section>


<?php require __DIR__ . '/../assets/layout/footer.php'; ?>