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

require_once __DIR__ . '/koneksi.php';

// =====================================
// PENGATURAN HEADER
// =====================================

$judul_halaman = 'Checkout';
$menu_aktif = 'keranjang';
$css_halaman = 'style/checkout.css';

// =====================================
// MENGAMBIL DATA KERANJANG
// =====================================

$items = [];
$total = 0;

foreach ($_SESSION['keranjang'] ?? [] as $id => $item) {

    $id = (int) $id;

    $query = mysqli_query($koneksi, "
        SELECT * FROM barang
        WHERE id_barang = $id
    ");

    $produk = mysqli_fetch_assoc($query);

    if (!$produk) {
        continue;
    }

    $jumlah = (int) $item['jumlah'];
    $harga = (int) $produk['harga'];

    $items[] = [
        'id' => $id,
        'nama' => $produk['nama_produk'],
        'harga' => $harga,
        'stok' => (int) $produk['stok'],
        'jumlah' => $jumlah
    ];

    $total += $harga * $jumlah;
}

// =====================================
// MENGAMBIL DATA PESANAN BERHASIL
// =====================================

$sukses = null;

if (isset($_GET['sukses'])) {

    $pesanan = $_SESSION['pesanan_terakhir'] ?? null;

    if ($pesanan) {

        $idStruk = (int) $pesanan['id'];

        $query = mysqli_query($koneksi, "
            SELECT * FROM pesanan
            WHERE id_pesanan = $idStruk
        ");

        $sukses = mysqli_fetch_assoc($query);

        if ($sukses) {

            $sukses['id'] = $idStruk;

            date_default_timezone_set('Asia/Jakarta');

            $sukses['tanggal'] = date(
                'd-m-Y H:i',
                strtotime($sukses['dibuat_pada'])
            );

            $sukses['items'] = [];

            $query = mysqli_query($koneksi, "
                SELECT detail_pesanan.*,
                       barang.nama_produk AS nama
                FROM detail_pesanan
                LEFT JOIN barang
                    ON barang.id_barang = detail_pesanan.id_barang
                WHERE id_pesanan = $idStruk
            ");

            while ($baris = mysqli_fetch_assoc($query)) {
                $sukses['items'][] = $baris;
            }
        }
    }
}

// =====================================
// MENGAMBIL DATA FORM SEMENTARA
// =====================================

$form = $_SESSION['checkout_form'] ?? [];

unset($_SESSION['checkout_form']);

$error = $_SESSION['checkout_error'] ?? '';

unset($_SESSION['checkout_error']);

$nama = $form['nama'] ?? '';
$hp = $form['no_hp'] ?? '';
$layanan = $form['layanan'] ?? 'Self Service';
$metode = $form['metode'] ?? 'Bayar di bengkel';
$catatan = $form['catatan'] ?? '';

// =====================================
// MENGAMBIL DAFTAR E-WALLET
// =====================================

$ewallet = [];

$query = mysqli_query($koneksi, "
    SELECT nama, nomor, atas_nama
    FROM metode_pembayaran
    WHERE aktif = 1
    ORDER BY id_metode
");

if ($query) {
    while ($baris = mysqli_fetch_assoc($query)) {
        $ewallet[] = $baris;
    }
}

// =====================================
// CEK KERANJANG KOSONG
// =====================================

if (!$sukses && empty($items)) {
    header('Location: keranjang.php');
    exit;
}

// =====================================
// HEADER
// =====================================

require __DIR__ . '/assets/layout/header.php';

?>

<style>
    /* Keterangan layanan: teks biasa + ikon tanda seru kuning */
    .keterangan-layanan {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        font-size: 14px;
        color: #4a5568;
    }

    .keterangan-ikon {
        flex-shrink: 0;
        margin-top: 1px;
    }

    /* Info e-wallet & upload bukti pembayaran */
    .info-rekening {
        margin-bottom: 14px;
        padding: 14px 16px;
        background: #f4f8fc;
        border: 1px solid #dde6ef;
        border-radius: 13px;
        font-size: 14px;
    }

    .info-rekening .baris {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        padding: 3px 0;
    }

    .info-rekening .baris span:first-child {
        color: #5b6b7c;
    }

    .info-rekening .baris b {
        text-align: right;
    }

    .info-rekening .nomor-rekening {
        font-size: 16px;
        letter-spacing: 1px;
    }
</style>

<h1 class="checkout-judul">CHECKOUT</h1>

<?php if ($sukses) : ?>

    <!-- =====================================
         PESANAN BERHASIL
    ====================================== -->

    <div class="checkout-sukses">

        <h2>Pesanan Berhasil!</h2>

        <p>Terima kasih sudah berbelanja di ZIO MOTOR.</p>

        <div class="bill">

            <h3>ZIO MOTOR</h3>

            <div class="bill-judul">STRUK PEMBELIAN</div>

            <p>
                No. Pesanan:
                #<?= (int) $sukses['id'] ?><br>

                Tanggal Pembelian:
                <?= htmlspecialchars($sukses['tanggal']) ?><br>

                Nama Pembeli:
                <?= htmlspecialchars($sukses['nama']) ?><br>

                No. HP:
                <?= htmlspecialchars($sukses['no_hp']) ?><br>

                Layanan:
                <?= htmlspecialchars($sukses['layanan']) ?><br>

                Metode Pembayaran:
                <?= htmlspecialchars($sukses['metode']) ?><br>

                Catatan:
                <?= htmlspecialchars($sukses['catatan'] ?: '-') ?>
            </p>

            <table>

                <tr>
                    <th>Produk</th>
                    <th>Jml</th>
                    <th>Harga</th>
                    <th>Subtotal</th>
                </tr>

                <?php foreach ($sukses['items'] as $i) : ?>

                    <tr>

                        <td>
                            <?= htmlspecialchars($i['nama'] ?? 'Produk dihapus') ?>
                        </td>

                        <td>
                            <?= (int) $i['jumlah'] ?>
                        </td>

                        <td>
                            Rp<?= number_format($i['harga'], 0, ',', '.') ?>
                        </td>

                        <td>
                            Rp<?= number_format(
                                $i['harga'] * $i['jumlah'],
                                0,
                                ',',
                                '.'
                            ) ?>
                        </td>

                    </tr>

                <?php endforeach; ?>

                <tr>
                    <th colspan="3">Total</th>

                    <th>
                        Rp<?= number_format($sukses['total'], 0, ',', '.') ?>
                    </th>
                </tr>

            </table>

            <div class="bill-footer">
                Terima kasih atas pembelian Anda.
            </div>

        </div>

        <button type="button" class="btn btn-primary" id="btnSimpan">

            <svg xmlns="http://www.w3.org/2000/svg"
                 width="18"
                 height="18"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="2"
                 stroke-linecap="round"
                 stroke-linejoin="round">

                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                <polyline points="7 10 12 15 17 10"/>
                <line x1="12" y1="15" x2="12" y2="3"/>

            </svg>

            Simpan

        </button>

        <a href="katalog.php" class="btn btn-primary">
            Kembali ke Katalog
        </a>

    </div>

<?php else : ?>

    <!-- =====================================
         FORM CHECKOUT
    ====================================== -->

    <div class="checkout-box">

        <?php foreach ($items as $i) : ?>

            <div class="d-flex justify-content-between gap-3">

                <span>
                    <?= htmlspecialchars($i['nama']) ?>
                    x <?= $i['jumlah'] ?>
                </span>

                <span>
                    Rp<?= number_format(
                        $i['harga'] * $i['jumlah'],
                        0,
                        ',',
                        '.'
                    ) ?>
                </span>

            </div>

        <?php endforeach; ?>

        <hr>

        <p class="d-flex justify-content-between">
            <b>Total</b>

            <b>
                Rp<?= number_format($total, 0, ',', '.') ?>
            </b>
        </p>

        <?php if ($error) : ?>

            <div class="alert alert-danger">
                <?= htmlspecialchars($error) ?>
            </div>

        <?php endif; ?>

        <form action="proses_checkout.php" method="post" enctype="multipart/form-data">

            <!-- NAMA PEMBELI -->

            <label class="form-label">
                Nama lengkap
            </label>

            <input
                class="form-control mb-3"
                type="text"
                name="nama"
                maxlength="100"
                value="<?= htmlspecialchars($nama) ?>"
                required
            >

            <!-- NOMOR HP -->

            <label class="form-label">
                Nomor HP / WhatsApp
            </label>

            <input
                class="form-control mb-3"
                type="tel"
                name="no_hp"
                pattern="\+?[0-9]{9,15}"
                value="<?= htmlspecialchars($hp) ?>"
                required
            >

            <!-- PILIH LAYANAN -->

            <label class="form-label">
                Pilih Layanan
            </label>

            <select
                class="form-select"
                name="layanan"
                id="pilihLayanan"
                required
            >

                <option
                    value="Self Service"
                    <?= $layanan === 'Self Service' ? 'selected' : '' ?>
                >
                    Self Service
                </option>

                <option
                    value="Full Service"
                    <?= $layanan === 'Full Service' ? 'selected' : '' ?>
                >
                    Full Service
                </option>

            </select>

            <!-- KETERANGAN LAYANAN -->

            <div class="keterangan-layanan mt-2 mb-3">

                <svg class="keterangan-ikon"
                     xmlns="http://www.w3.org/2000/svg"
                     width="20"
                     height="20"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="#f5b301"
                     stroke-width="2"
                     stroke-linecap="round"
                     stroke-linejoin="round">

                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" y1="7" x2="12" y2="13"/>
                    <line x1="12" y1="17" x2="12.01" y2="17"/>

                </svg>

                <span id="keteranganLayanan"></span>

            </div>

            <!-- METODE PEMBAYARAN -->

            <label class="form-label">
                Metode pembayaran
            </label>

            <select
                class="form-select mb-3"
                name="metode"
                id="pilihMetode"
                required
            >

                <option
                    value="Bayar di bengkel"
                    <?= $metode === 'Bayar di bengkel' ? 'selected' : '' ?>
                >
                    Bayar di bengkel
                </option>

<?php foreach ($ewallet as $e) : ?>

                    <option
                        value="<?= htmlspecialchars($e['nama']) ?>"
                        <?= $metode === $e['nama'] ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($e['nama']) ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <!-- INFO E-WALLET & BUKTI PEMBAYARAN -->

            <div
                id="blokPembayaran"
                class="mb-3"
                <?= $metode === 'Bayar di bengkel' ? 'hidden' : '' ?>
            >

                <?php foreach ($ewallet as $e) : ?>

                    <div
                        class="info-rekening"
                        data-metode="<?= htmlspecialchars($e['nama']) ?>"
                        <?= $metode === $e['nama'] ? '' : 'hidden' ?>
                    >

                        <div class="baris">
                            <span>E-wallet</span>
                            <b><?= htmlspecialchars($e['nama']) ?></b>
                        </div>

                        <div class="baris">
                            <span>Nomor</span>
                            <b class="nomor-rekening">
                                <?= htmlspecialchars($e['nomor']) ?>
                            </b>
                        </div>

                        <div class="baris">
                            <span>Atas Nama</span>
                            <b><?= htmlspecialchars($e['atas_nama']) ?></b>
                        </div>

                    </div>

                <?php endforeach; ?>

                <label class="form-label" for="buktiPembayaran">
                    Unggah bukti pembayaran
                </label>

                <input
                    class="form-control"
                    type="file"
                    name="bukti_pembayaran"
                    id="buktiPembayaran"
                    accept=".png,.jpg,.jpeg,.pdf,image/png,image/jpeg,application/pdf"
                >

                <div class="form-text">
                    Format PNG, JPG, atau PDF. Ukuran maksimal 2 MB.
                </div>

            </div>

            <!-- CATATAN -->

            <label class="form-label">
                Catatan (opsional)
            </label>

            <textarea
                class="form-control mb-3"
                name="catatan"
                maxlength="255"
            ><?= htmlspecialchars($catatan) ?></textarea>

            <!-- TOMBOL PESANAN -->

            <button class="btn btn-primary w-100">
                Buat Pesanan
            </button>

        </form>

    </div>

<?php endif; ?>


<script>

// =====================================
// KETERANGAN PILIHAN LAYANAN
// =====================================

document.addEventListener('DOMContentLoaded', function () {

    const pilihLayanan = document.getElementById('pilihLayanan');
    const keteranganLayanan = document.getElementById('keteranganLayanan');

    if (!pilihLayanan || !keteranganLayanan) {
        return;
    }

    function tampilkanKeterangan() {

        if (pilihLayanan.value === 'Self Service') {

            keteranganLayanan.textContent =
                'Self Service: Tidak ada biaya jasa tambahan. Anda hanya membayar total harga produk.';

        } else if (pilihLayanan.value === 'Full Service') {

            keteranganLayanan.textContent =
                'Full Service: Dikenakan biaya jasa tambahan di luar total harga produk. Besaran biaya ditentukan oleh pihak bengkel.';

        }

    }

    tampilkanKeterangan();

    pilihLayanan.addEventListener('change', tampilkanKeterangan);

});

// =====================================
// INFO E-WALLET & BUKTI PEMBAYARAN
// =====================================

document.addEventListener('DOMContentLoaded', function () {

    const pilihMetode = document.getElementById('pilihMetode');
    const blokPembayaran = document.getElementById('blokPembayaran');
    const buktiPembayaran = document.getElementById('buktiPembayaran');
    const infoEwallet = document.querySelectorAll('.info-rekening');

    if (!pilihMetode || !blokPembayaran || !buktiPembayaran) {
        return;
    }

    const BATAS_UKURAN = 2 * 1024 * 1024; // 2 MB
    const TIPE_DIIZINKAN = ['image/png', 'image/jpeg', 'application/pdf'];

    function aturBlokPembayaran() {

        const bayarOnline = pilihMetode.value !== 'Bayar di bengkel';

        blokPembayaran.hidden = !bayarOnline;
        buktiPembayaran.required = bayarOnline;

        infoEwallet.forEach(function (kotak) {
            kotak.hidden = kotak.dataset.metode !== pilihMetode.value;
        });

        if (!bayarOnline) {
            buktiPembayaran.value = '';
        }

    }

    aturBlokPembayaran();

    pilihMetode.addEventListener('change', aturBlokPembayaran);

    buktiPembayaran.addEventListener('change', function () {

        const file = buktiPembayaran.files[0];

        if (!file) {
            return;
        }

        if (!TIPE_DIIZINKAN.includes(file.type)) {

            alert('Bukti pembayaran harus berformat PNG, JPG, atau PDF.');
            buktiPembayaran.value = '';
            return;

        }

        if (file.size > BATAS_UKURAN) {

            alert('Ukuran bukti pembayaran maksimal 2 MB.');
            buktiPembayaran.value = '';

        }

    });

});

</script>

<!-- LIBRARY UNTUK MENYIMPAN STRUK SEBAGAI PNG -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

<!-- JAVASCRIPT CHECKOUT -->
<script src="js/checkout.js"></script>