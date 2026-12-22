
<?php

$judul_halaman = 'Informasi Bengkel';
$menu_aktif = 'informasi';
$css_halaman = 'style/informasi.css';
$fontawesome = true;

require __DIR__ . '/assets/layout/header.php';
require_once __DIR__ . '/koneksi.php';

// =====================================
// AMBIL DATA INFORMASI BENGKEL
// =====================================

$query = mysqli_query($koneksi, "
    SELECT *
    FROM informasi_bengkel
    LIMIT 1
");

$info = mysqli_fetch_assoc($query);

// =====================================
// KOORDINAT BENGKEL
// =====================================

$lokasi = explode(',', $info['peta'] ?? '');

$latitude = trim($lokasi[0] ?? '-0.8296144932889932');
$longitude = trim($lokasi[1] ?? '100.35281087748116');

// =====================================
// NOMOR WHATSAPP
// =====================================

$telepon = preg_replace('/\D/', '', $info['kontak'] ?? '');

// Mengubah 08 menjadi 628
if (substr($telepon, 0, 1) === '0') {
    $telepon = '62' . substr($telepon, 1);
}

// Mengubah 8 menjadi 628
elseif (substr($telepon, 0, 1) === '8') {
    $telepon = '62' . $telepon;
}

// Link WhatsApp langsung ke chat pribadi
$whatsapp = !empty($telepon)
    ? "https://wa.me/" . $telepon
    : '#';

// =====================================
// GOOGLE MAPS
// =====================================

$googleMaps = "https://www.google.com/maps?q={$latitude},{$longitude}&z=17&output=embed";

$rute = "https://www.google.com/maps/dir/?api=1&destination={$latitude},{$longitude}";

?>

<section class="information-section">

    <h1 class="judul-informasi">
        INFORMASI BENGKEL
    </h1>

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

                    <p>
                        <?= htmlspecialchars($info['alamat'] ?? '-') ?>
                    </p>
                </div>

            </div>


            <!-- JAM OPERASIONAL -->

            <div class="information-item">

                <div class="information-icon">
                    <i class="fa-regular fa-clock"></i>
                </div>

                <div>
                    <h3>Jam Operasional</h3>

                    <p>
                        <?= htmlspecialchars($info['jam_operasional'] ?? '-') ?>
                    </p>
                </div>

            </div>


            <!-- LAYANAN BENGKEL -->

            <div class="information-item">

                <div class="information-icon">
                    <i class="fa-solid fa-wrench"></i>
                </div>

                <div>
                    <h3>Layanan Bengkel</h3>

                    <p>
                        <?= htmlspecialchars($info['layanan'] ?? '-') ?>
                    </p>
                </div>

            </div>


            <!-- CONTACT PERSON -->

            <div class="information-item">

                <div class="information-icon">
                    <i class="fa-solid fa-phone"></i>
                </div>

                <div class="contact-detail">

                    <h3>Contact Person</h3>

                    <p>
                        <?= htmlspecialchars($info['kontak'] ?? '-') ?>
                    </p>

                    <div class="information-buttons">

                        <!-- WHATSAPP -->

                        <a
                            href="<?= htmlspecialchars($whatsapp) ?>"
                            class="contact-button"
                            target="_blank"
                            rel="noopener noreferrer"
                        >

                            <i class="fa-brands fa-whatsapp"></i>
                            Hubungi Kami

                        </a>


                        <!-- GOOGLE MAPS -->

                        <a
                            href="<?= htmlspecialchars($rute) ?>"
                            class="navigation-button"
                            target="_blank"
                            rel="noopener noreferrer"
                        >

                            <i class="fa-solid fa-location-arrow"></i>
                            Rute Navigasi

                        </a>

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

</section>


<?php

require __DIR__ . '/assets/layout/footer.php';

?>
