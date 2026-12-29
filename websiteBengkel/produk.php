<?php
require_once __DIR__ . '/auth.php';

if (!sudah_login()) {
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'] ?? '';
    header('Location: login.php');
    exit;
}

include 'koneksi.php';

// =====================================
// MENGAMBIL ID MEREK
// =====================================
$idMerek = isset($_GET['id_merek'])
    ? mysqli_real_escape_string($koneksi, $_GET['id_merek'])
    : '';

if ($idMerek == '') {
    header("Location: katalog.php");
    exit;
}

// =====================================
// MENGAMBIL NAMA MEREK
// =====================================
$queryMerek = mysqli_query($koneksi, "
    SELECT * FROM merek
    WHERE id_merek = '$idMerek'
");

$merek = mysqli_fetch_assoc($queryMerek);

if (!$merek) {
    header("Location: katalog.php");
    exit;
}

// =====================================
// MENGAMBIL DATA PRODUK
// =====================================
$queryProduk = mysqli_query($koneksi, "
    SELECT
        barang.*,
        kategori.nama_kategori,
        merek.nama_merek
    FROM barang
    INNER JOIN kategori
        ON barang.id_kategori = kategori.id_kategori
    INNER JOIN merek
        ON barang.id_merek = merek.id_merek
    WHERE barang.id_merek = '$idMerek'
    ORDER BY barang.nama_produk ASC
");

// =====================================
// MENGHITUNG JUMLAH KERANJANG
// =====================================
$jumlahKeranjang = 0;

if (isset($_SESSION['keranjang'])) {
    foreach ($_SESSION['keranjang'] as $item) {
        $jumlahKeranjang += $item['jumlah'];
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        Produk <?php echo htmlspecialchars($merek['nama_merek']); ?> | ZIO MOTOR
    </title>

    <link rel="stylesheet" href="style/produk.css">
</head>

<body>

<!-- =====================================
     NOTIFIKASI CUSTOM
===================================== -->

<div id="notifikasi" class="notifikasi">
    <span id="ikonNotifikasi"></span>
    <span id="pesanNotifikasi"></span>
</div>


<div class="container">

    <!-- =====================================
         HEADER PRODUK
    ====================================== -->

    <div class="header-produk">

        <h1>
            Produk <?php echo htmlspecialchars($merek['nama_merek']); ?>
        </h1>

    </div>


    <!-- =====================================
         FILTER DAN KERANJANG
    ====================================== -->

    <div class="filter-produk">

        <input
            type="text"
            placeholder="Cari produk..."
            id="cariProduk"
        >

        <select id="urutkanProduk">
            <option value="">Urutkan</option>
            <option value="stok-terbanyak">Stok terbanyak</option>
            <option value="stok-tersedikit">Stok tersedikit</option>
            <option value="harga-terendah">Harga terendah</option>
            <option value="harga-tertinggi">Harga tertinggi</option>
        </select>

        <!-- IKON KERANJANG -->
        <a href="keranjang.php" class="keranjang" title="Keranjang">

            <svg xmlns="http://www.w3.org/2000/svg"
                width="26"
                height="26"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
                stroke-linecap="round"
                stroke-linejoin="round">

                <circle cx="8" cy="21" r="1"/>
                <circle cx="19" cy="21" r="1"/>

                <path d="M2.5 3h2l2.7 12.4a2 2 0 0 0 2 1.6h8.9a2 2 0 0 0 2-1.6L22 7H5.5"/>

            </svg>

            <span class="cart-count">
                <?php echo $jumlahKeranjang; ?>
            </span>

        </a>

    </div>


    <!-- =====================================
         DAFTAR PRODUK
    ====================================== -->

    <div class="grid-produk" id="daftarProduk">

        <?php if ($queryProduk && mysqli_num_rows($queryProduk) > 0) { ?>

            <?php while ($produk = mysqli_fetch_assoc($queryProduk)) { ?>

                <div class="card-produk"

                    data-nama="<?php echo htmlspecialchars(strtolower($produk['nama_produk'])); ?>"

                    data-harga="<?php echo $produk['harga']; ?>"

                    data-stok="<?php echo $produk['stok']; ?>">

                    <div class="foto-produk">

                        <?php if (!empty($produk['gambar'])) { ?>

                            <img
                                src="assets/<?php echo htmlspecialchars($produk['gambar']); ?>"
                                alt="<?php echo htmlspecialchars($produk['nama_produk']); ?>"
                            >

                        <?php } else { ?>

                            <div class="tanpa-gambar">
                                Foto Produk
                            </div>

                        <?php } ?>

                    </div>


                    <div class="detail-produk">

                        <h3>
                            <?php echo htmlspecialchars($produk['nama_produk']); ?>
                        </h3>

                        <p class="kategori">
                            <?php echo htmlspecialchars($produk['nama_kategori']); ?>
                        </p>


                        <div class="baris-harga">

                            <p class="harga">
                                Rp <?php echo number_format($produk['harga'], 0, ',', '.'); ?>
                            </p>

                            <button
                                type="button"
                                class="btn-tambah"
                                data-id="<?php echo $produk['id_barang']; ?>"
                                data-stok="<?php echo $produk['stok']; ?>"
                            >
                                <span class="ikon-plus"></span>
                            </button>

                        </div>


                        <p class="stok">
                            Stok: <?php echo htmlspecialchars($produk['stok']); ?>
                        </p>

                    </div>

                </div>

            <?php } ?>

        <?php } else { ?>

            <p class="pesan-kosong">
                Belum ada produk untuk merek ini.
            </p>

        <?php } ?>

    </div>


    <p id="produkTidakAda" style="display: none;">
        Produk tidak ditemukan.
    </p>


    <!-- =====================================
         TOMBOL KEMBALI DI BAGIAN BAWAH
    ====================================== -->

    <div class="footer-produk">
        <a href="katalog.php" class="btn-kembali">
            Kembali
        </a>
    </div>

</div>


<script>

// =====================================
// PENCARIAN DAN PENGURUTAN PRODUK
// =====================================

const inputCari = document.getElementById('cariProduk');
const dropdownUrut = document.getElementById('urutkanProduk');
const daftarProduk = document.getElementById('daftarProduk');
const pesanTidakAda = document.getElementById('produkTidakAda');

function tampilkanProduk() {

    const kartuProduk = Array.from(
        daftarProduk.querySelectorAll('.card-produk')
    );

    const kataKunci = inputCari.value.toLowerCase().trim();
    const pilihanUrut = dropdownUrut.value;

    let jumlahProduk = 0;

    kartuProduk.forEach(function(produk) {

        const nama = produk.dataset.nama;

        if (nama.includes(kataKunci)) {

            produk.style.display = '';
            jumlahProduk++;

        } else {

            produk.style.display = 'none';

        }

    });

    if (jumlahProduk === 0 && kartuProduk.length > 0) {
        pesanTidakAda.style.display = 'block';
    } else {
        pesanTidakAda.style.display = 'none';
    }

    if (pilihanUrut === 'harga-terendah') {

        kartuProduk.sort(function(a, b) {
            return Number(a.dataset.harga) - Number(b.dataset.harga);
        });

    } else if (pilihanUrut === 'harga-tertinggi') {

        kartuProduk.sort(function(a, b) {
            return Number(b.dataset.harga) - Number(a.dataset.harga);
        });

    } else if (pilihanUrut === 'stok-terbanyak') {

        kartuProduk.sort(function(a, b) {
            return Number(b.dataset.stok) - Number(a.dataset.stok);
        });

    } else if (pilihanUrut === 'stok-tersedikit') {

        kartuProduk.sort(function(a, b) {
            return Number(a.dataset.stok) - Number(b.dataset.stok);
        });

    }

    kartuProduk.forEach(function(produk) {
        daftarProduk.appendChild(produk);
    });

}

inputCari.addEventListener('input', tampilkanProduk);
dropdownUrut.addEventListener('change', tampilkanProduk);


// =====================================
// NOTIFIKASI CUSTOM
// =====================================

const notifikasi = document.getElementById('notifikasi');
const ikonNotifikasi = document.getElementById('ikonNotifikasi');
const pesanNotifikasi = document.getElementById('pesanNotifikasi');

let waktuNotifikasi;

function tampilkanNotifikasi(berhasil, pesan) {

    notifikasi.className = 'notifikasi';

    if (berhasil) {

        notifikasi.classList.add('berhasil');
        ikonNotifikasi.textContent = '✓';

    } else {

        notifikasi.classList.add('gagal');
        ikonNotifikasi.textContent = '!';

    }

    pesanNotifikasi.textContent = pesan;

    void notifikasi.offsetWidth;

    notifikasi.classList.add('aktif');

    clearTimeout(waktuNotifikasi);

    waktuNotifikasi = setTimeout(function() {

        notifikasi.classList.remove('aktif');

    }, 3000);

}


// =====================================
// MENAMBAHKAN PRODUK KE KERANJANG
// =====================================

const tombolTambah = document.querySelectorAll('.btn-tambah');
const badgeKeranjang = document.querySelector('.cart-count');

tombolTambah.forEach(function(tombol) {

    tombol.addEventListener('click', function() {

        const idBarang = this.dataset.id;

        const data = new FormData();

        data.append('id_barang', idBarang);

        fetch('tambah_keranjang.php', {

            method: 'POST',
            body: data

        })

        .then(function(response) {

            return response.json();

        })

        .then(function(hasil) {

            if (hasil.status) {

                badgeKeranjang.textContent = hasil.total;

                tampilkanNotifikasi(true, hasil.pesan);

            } else {

                tampilkanNotifikasi(false, hasil.pesan);

            }

        })

        .catch(function(error) {

            console.error('Kesalahan:', error);

            tampilkanNotifikasi(
                false,
                'Gagal menambahkan produk ke keranjang!'
            );

        });

    });

});

</script>

</body>
</html>