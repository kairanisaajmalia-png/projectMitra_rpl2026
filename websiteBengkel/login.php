
<?php

// =====================================
// SESSION DAN KONEKSI
// =====================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'koneksi.php';
require_once 'auth.php';

// =====================================
// CEK JIKA SUDAH LOGIN
// =====================================

if (sudah_login()) {

    if (role_sekarang() === 'admin') {
        header('Location: admin/informasi.php');
    } else {
        header('Location: ' . halaman_awal(role_sekarang()));
    }

    exit;
}

// =====================================
// VARIABEL NOTIFIKASI
// =====================================

$error = '';
$jenis_error = '';

// =====================================
// PROSES LOGIN
// =====================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // =====================================
    // CEK CSRF
    // =====================================

    if (!csrf_valid()) {

        $error = 'Sesi tidak valid. Silakan muat ulang halaman.';
        $jenis_error = 'error';

    } else {

        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        // =====================================
        // CEK INPUT KOSONG
        // =====================================

        if ($username === '' && $password === '') {

            $error = 'Username dan kata sandi wajib diisi.';
            $jenis_error = 'warning';

        } elseif ($username === '') {

            $error = 'Username belum diisi.';
            $jenis_error = 'warning';

        } elseif ($password === '') {

            $error = 'Kata sandi belum diisi.';
            $jenis_error = 'warning';

        } else {

            // =====================================
            // CARI USER DI DATABASE
            // =====================================

            $stmt = $koneksi->prepare("
                SELECT id_user, username, password, nama, role
                FROM user
                WHERE username = ?
                LIMIT 1
            ");

            if ($stmt) {

                $stmt->bind_param("s", $username);
                $stmt->execute();

                $hasil = $stmt->get_result();
                $user = $hasil->fetch_assoc();

                $stmt->close();

                // =====================================
                // VERIFIKASI PASSWORD
                // =====================================

                $passwordBenar = false;

                if ($user) {

                    // PASSWORD SUDAH BERBENTUK HASH

                    if (password_verify($password, $user['password'])) {

                        $passwordBenar = true;

                    }

                    // PASSWORD LAMA MASIH BERUPA TEKS BIASA

                    elseif (
                        hash_equals(
                            (string) $user['password'],
                            (string) $password
                        )
                    ) {

                        $passwordBenar = true;

                        // UBAH PASSWORD MENJADI HASH

                        $passwordBaru = password_hash(
                            $password,
                            PASSWORD_DEFAULT
                        );

                        $update = $koneksi->prepare("
                            UPDATE user
                            SET password = ?
                            WHERE id_user = ?
                        ");

                        if ($update) {

                            $update->bind_param(
                                "si",
                                $passwordBaru,
                                $user['id_user']
                            );

                            $update->execute();
                            $update->close();

                        }
                    }
                }

                // =====================================
                // JIKA PASSWORD BENAR
                // =====================================

                if ($passwordBenar) {

                    // =====================================
                    // VALIDASI ROLE
                    // =====================================

                    $roleValid = [
                        'owner',
                        'admin',
                        'pelanggan'
                    ];

                    if (!in_array($user['role'], $roleValid, true)) {

                        $error = 'Role akun tidak dikenali.';
                        $jenis_error = 'error';

                    } else {

                        // =====================================
                        // BUAT SESSION LOGIN
                        // =====================================

                        session_regenerate_id(true);

                        $_SESSION['id_user'] = $user['id_user'];
                        $_SESSION['username'] = $user['username'];
                        $_SESSION['nama'] = $user['nama'];
                        $_SESSION['role'] = $user['role'];

                        require_once __DIR__ . '/keranjang_db.php';
                        muat_keranjang($koneksi);

                        // HAPUS TOKEN CSRF LAMA

                        unset($_SESSION['csrf']);

                        // =====================================
                        // REDIRECT BERDASARKAN ROLE
                        // =====================================

                        if ($user['role'] === 'admin') {

                            // ADMIN MASUK KE HALAMAN INFORMASI ADMIN

                            unset($_SESSION['redirect_after_login']);

                            header('Location: admin/informasi.php');

                        } else {

                            // OWNER DAN PELANGGAN

                            $tujuan = $_SESSION['redirect_after_login'] ?? '';

                            unset($_SESSION['redirect_after_login']);

                            if (
                                is_string($tujuan) &&
                                preg_match('#^/(?!/)[^\\\\]*$#', $tujuan)
                            ) {

                                header('Location: ' . $tujuan);

                            } else {

                                header(
                                    'Location: ' .
                                    halaman_awal($user['role'])
                                );

                            }
                        }

                        exit;
                    }

                } else {

                    // =====================================
                    // PASSWORD SALAH
                    // =====================================

                    $error = 'Username atau kata sandi yang kamu masukkan salah.';
                    $jenis_error = 'error';

                }

            } else {

                $error = 'Terjadi kesalahan saat mengakses database.';
                $jenis_error = 'error';

            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | ZIO MOTOR</title>

    <link rel="stylesheet" href="style/login.css">
</head>

<body>

    <div class="login-container">

        <!-- LOGO -->
        <div class="logo-area">
            <img src="assets/logoTransparan.png" alt="Logo ZIO MOTOR">
        </div>

        <!-- JUDUL -->
        <div class="login-heading">
            <h3>Selamat Datang</h3>
            <p>Silakan masuk ke akun Anda</p>
        </div>

        <!-- NOTIFIKASI -->
        <?php if ($error !== '') { ?>

            <div class="notify-box <?= htmlspecialchars($jenis_error) ?>" id="notifyBox">

                <div class="notify-icon">
                    <?= $jenis_error === 'warning' ? '!' : '×' ?>
                </div>

                <div class="notify-content">

                    <strong>
                        <?= $jenis_error === 'warning'
                            ? 'Perhatian!'
                            : 'Login Gagal!' ?>
                    </strong>

                    <p><?= htmlspecialchars($error) ?></p>

                </div>

                <button
                    type="button"
                    class="notify-close"
                    onclick="tutupNotify()"
                >
                    &times;
                </button>

            </div>

        <?php } ?>

        <!-- FORM LOGIN -->
        <form action="login.php" method="POST" id="formLogin" novalidate>

            <input
                type="hidden"
                name="csrf"
                value="<?= htmlspecialchars(csrf_token()) ?>"
            >

            <div class="input-group">

                <label for="username">Username</label>

                <input
                    type="text"
                    id="username"
                    name="username"
                    placeholder="Masukkan username"
                    value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                >

            </div>

            <div class="input-group">

                <label for="password">Kata Sandi</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan kata sandi"
                >

            </div>

            <button type="submit" name="login" value="1">
                LOGIN
            </button>

        </form>

        <!-- DAFTAR -->
        <p class="link-bawah">
            Belum punya akun?
            <a href="register.php">Daftar</a>
        </p>

    </div>

    <script src="js/login.js"></script>

</body>
</html>
