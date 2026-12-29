
<?php
session_start();
require 'koneksi.php';
require 'auth.php';

// Jika sudah login, arahkan sesuai role
if (sudah_login()) {
    header('Location: ' . halaman_awal(role_sekarang()));
    exit;
}

$error = "";
$sukses = "";

if (isset($_POST['daftar'])) {

    // Mengambil data dari form
    $nama     = trim($_POST['nama'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $ulang    = $_POST['password2'] ?? '';

    // Validasi data
    if (!csrf_valid()) {
        $error = "Sesi tidak valid. Muat ulang halaman.";

    } elseif ($nama === '' || $username === '') {
        $error = "Nama dan username wajib diisi.";

    } elseif (!preg_match('/^[a-zA-Z0-9_]{4,30}$/', $username)) {
        $error = "Username 4-30 karakter: huruf, angka, atau underscore.";

    } elseif (strlen($password) < 6) {
        $error = "Kata sandi minimal 6 karakter.";

    } elseif ($password !== $ulang) {
        $error = "Konfirmasi kata sandi tidak sama.";

    } else {

        // Memeriksa username
        $cek = $koneksi->prepare(
            "SELECT 1 FROM user WHERE username = ?"
        );

        $cek->bind_param("s", $username);
        $cek->execute();

        $ada = $cek->get_result()->num_rows > 0;

        $cek->close();

        if ($ada) {
            $error = "Username sudah dipakai.";

        } else {

            // Mengenkripsi password
            $hash = password_hash($password, PASSWORD_DEFAULT);

            // Role pelanggan dikunci
            $role = 'pelanggan';

            // Menyimpan akun pelanggan
            $stmt = $koneksi->prepare(
                "INSERT INTO user (username, password, nama, role)
                 VALUES (?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "ssss",
                $username,
                $hash,
                $nama,
                $role
            );

            if ($stmt->execute()) {
                $sukses = "Akun berhasil dibuat. Silakan login.";
            } else {
                $error = "Registrasi gagal. Silakan coba kembali.";
            }

            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Daftar | ZIO MOTOR</title>

    <link rel="stylesheet" href="style/login.css">
</head>

<body>

    <div class="login-container">

        <div class="logo-area">
            <img src="assets/logoTransparan.png" alt="Logo ZIO MOTOR">
        </div>

        <div class="login-heading">
            <h3>Buat Akun</h3>
            <p>Daftar sebagai pelanggan</p>
        </div>

        <?php if ($error !== "") { ?>
            <div class="alert-error">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php } ?>

        <?php if ($sukses !== "") { ?>
            <div class="alert-sukses">
                <?= htmlspecialchars($sukses) ?>
            </div>
        <?php } ?>

        <form action="" method="POST">

            <input
                type="hidden"
                name="csrf"
                value="<?= htmlspecialchars(csrf_token()) ?>"
            >

            <div class="input-group">
                <label for="nama">Nama Lengkap</label>

                <input
                    type="text"
                    id="nama"
                    name="nama"
                    placeholder="Masukkan nama"
                    value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>"
                    required
                >
            </div>

            <div class="input-group">
                <label for="username">Username</label>

                <input
                    type="text"
                    id="username"
                    name="username"
                    placeholder="Masukkan username"
                    value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                    required
                >
            </div>

            <div class="input-group">
                <label for="password">Kata Sandi</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Minimal 6 karakter"
                    required
                >
            </div>

            <div class="input-group">
                <label for="password2">Ulangi Kata Sandi</label>

                <input
                    type="password"
                    id="password2"
                    name="password2"
                    placeholder="Ulangi kata sandi"
                    required
                >
            </div>

            <button type="submit" name="daftar">
                DAFTAR
            </button>

        </form>

        <p class="link-bawah">
            Sudah punya akun?
            <a href="login.php">Login</a>
        </p>

    </div>

</body>
</html>
