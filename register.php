
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/config.php';

$db = new Database();

$pesan = "";
$jenis_pesan = "";

if (isset($_POST['cregister'])) {

    $nama = trim($_POST['nama']);
    $password = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi'];

    // Memeriksa semua kolom
    if ($nama == "" || $password == "" || $konfirmasi == "") {
        $pesan = "Semua kolom wajib diisi!";
        $jenis_pesan = "danger";

    } elseif (strlen($nama) < 3) {
        $pesan = "Username minimal 3 karakter!";
        $jenis_pesan = "danger";

    } elseif (strlen($password) < 6) {
        $pesan = "Password minimal 6 karakter!";
        $jenis_pesan = "danger";

    } elseif ($password != $konfirmasi) {
        $pesan = "Konfirmasi password tidak sesuai!";
        $jenis_pesan = "danger";

    } else {

        // Memeriksa username yang sudah digunakan
        $cek = $db->countWhere("users", [
            'username' => $nama
        ]);

        if ($cek > 0) {

            $pesan = "Username sudah digunakan!";
            $jenis_pesan = "danger";

        } else {

            // Password MD5 menyesuaikan login.php saat ini
            $pass = md5($password);

            // Menyimpan data pengguna
            $data = [
                'nama' => $nama,
                'username' => $nama,
                'pass' => $pass,
                'role' => 'pemilik'
            ];

            $simpan = $db->insert("users", $data);

            if ($simpan) {
                echo "<script>
                    alert('Pendaftaran berhasil! Silakan login.');
                    window.location='login.php';
                </script>";
                exit;
            } else {
                $pesan = "Pendaftaran gagal. Silakan coba lagi.";
                $jenis_pesan = "danger";
            }
        }
    }
}
?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PALMORA | Register</title>

    <!-- Font -->
    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.0/index.css">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <!-- AdminLTE -->
    <link rel="stylesheet" href="assets/css/adminlte.css">

    <style>
        body {
            background: #edf3ed;
            font-family: 'Source Sans 3', sans-serif;
        }

        .register-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
        }

        .register-box {
            width: 430px;
            max-width: 100%;
        }

        .register-logo a {
            color: #24613b;
            font-size: 38px;
            font-weight: bold;
            text-decoration: none;
            letter-spacing: 2px;
        }

        .register-logo span {
            display: block;
            font-size: 14px;
            color: #6c806f;
            letter-spacing: 0;
            margin-top: 5px;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.08);
        }

        .card-body {
            padding: 35px;
        }

        .register-box-msg {
            color: #667568;
            margin-bottom: 25px;
        }

        .form-control {
            padding: 12px;
        }

        .input-group-text {
            background: #f5f8f5;
        }

        .btn-palmora {
            background: #28643b;
            color: white;
            border: none;
            padding: 11px;
            font-weight: 600;
        }

        .btn-palmora:hover {
            background: #194a2a;
            color: white;
        }

        .login-link {
            color: #28643b;
            text-decoration: none;
            font-weight: 600;
        }

        .login-link:hover {
            text-decoration: underline;
        }

        .register-footer {
            text-align: center;
            color: #89958b;
            font-size: 13px;
            margin-top: 20px;
        }
    </style>
</head>

<body class="register-page">

    <main class="register-box">

        <!-- Logo PALMORA -->
        <div class="register-logo text-center">
            <a href="index.php">
                <b>PALM</b>ORA
            </a>

            <span>
                Sistem Informasi Penjualan TBS Kelapa Sawit
            </span>
        </div>

        <!-- Register Card -->
        <div class="card">

            <div class="card-body">

                <p class="register-box-msg">
                    Buat akun baru untuk menggunakan PALMORA
                </p>

                <!-- Pesan -->
                <?php if ($pesan != "") { ?>
                    <div class="alert alert-<?php echo $jenis_pesan; ?>">
                        <?php echo htmlspecialchars($pesan); ?>
                    </div>
                <?php } ?>

                <form action="" method="POST">

                    <!-- Username -->
                    <div class="input-group mb-3">

                        <input
                            type="text"
                            name="nama"
                            class="form-control"
                            placeholder="Username"
                            minlength="3"
                            maxlength="100"
                            value="<?php echo isset($_POST['nama']) ? htmlspecialchars($_POST['nama']) : ''; ?>"
                            required
                        >

                        <div class="input-group-text">
                            <span class="bi bi-person"></span>
                        </div>

                    </div>

                    <!-- Password -->
                    <div class="input-group mb-3">

                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            placeholder="Password"
                            minlength="6"
                            required
                        >

                        <div class="input-group-text">
                            <span class="bi bi-lock-fill"></span>
                        </div>

                    </div>

                    <!-- Konfirmasi Password -->
                    <div class="input-group mb-3">

                        <input
                            type="password"
                            name="konfirmasi"
                            class="form-control"
                            placeholder="Konfirmasi Password"
                            minlength="6"
                            required
                        >

                        <div class="input-group-text">
                            <span class="bi bi-shield-lock"></span>
                        </div>

                    </div>

                    <!-- Role -->
                    <div class="mb-3">
                        <label class="form-label">Hak Akses</label>

                        <input
                            type="text"
                            class="form-control"
                            value="Pemilik Kebun"
                            readonly
                        >
                    </div>

                    <!-- Tombol Daftar -->
                    <div class="d-grid gap-2">

                        <button
                            type="submit"
                            name="cregister"
                            value="1"
                            class="btn btn-palmora"
                        >
                            <i class="bi bi-person-plus me-2"></i>
                            Daftar Sekarang
                        </button>

                    </div>

                </form>

                <hr>

                <div class="text-center">

                    <p class="mb-1">
                        Sudah memiliki akun?
                    </p>

                    <a href="login.php" class="login-link">
                        Masuk ke Akun
                    </a>

                </div>

            </div>

        </div>

        <div class="register-footer">
            &copy; <?php echo date("Y"); ?> PALMORA.
            All Rights Reserved.
        </div>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/adminlte.js"></script>

</body>
</html>
