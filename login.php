
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

require_once __DIR__ . "/config.php";

$db = new Database();

$pesan = "";

if (isset($_POST['clogin'])) {

    $tuser = trim($_POST['tuser']);
    $tpass = md5($_POST['tpass']);

    // Memeriksa akun pengguna
    $d = $db->get("users", [
        'username' => $tuser,
        'pass' => $tpass
    ]);

    if ($d) {

        // Menghapus session role sebelumnya
        unset($_SESSION['admin']);
        unset($_SESSION['pemilik']);

        session_regenerate_id(true);

        $role = strtolower(trim($d['role']));

        // Login Admin
        if ($role == "admin") {

            $_SESSION['admin'] = true;
            $_SESSION['id_user'] = $d['id_user'];
            $_SESSION['nama'] = $d['nama'];
            $_SESSION['role'] = "admin";

            header("Location: ./Admin/");
            exit;

        }

        // Login Pemilik Kebun
        elseif ($role == "pemilik") {

            $_SESSION['pemilik'] = true;
            $_SESSION['id_user'] = $d['id_user'];
            $_SESSION['nama'] = $d['nama'];
            $_SESSION['role'] = "pemilik";

            header("Location: ./Pemilik_Kebun/");
            exit;

        }

        else {
            $pesan = "Hak akses tidak ditemukan. Role akun: " . htmlspecialchars($role);
        }

    } else {
        $pesan = "Username atau Password Salah!";
    }
}
?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PALMORA | Login</title>

    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.0/index.css">

    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="assets/css/adminlte.css">

    <style>
        body {
            background: #edf3ed;
            font-family: 'Source Sans 3', sans-serif;
        }

        .login-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-box {
            width: 400px;
            max-width: 100%;
        }

        .login-logo a {
            color: #24613b;
            font-size: 38px;
            font-weight: bold;
            text-decoration: none;
            letter-spacing: 2px;
        }

        .login-logo span {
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

        .login-card-body {
            padding: 35px;
            border-radius: 12px;
        }

        .login-box-msg {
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

        .register-link {
            color: #28643b;
            text-decoration: none;
            font-weight: 600;
        }

        .register-link:hover {
            text-decoration: underline;
        }

        .login-footer {
            text-align: center;
            color: #89958b;
            font-size: 13px;
            margin-top: 20px;
        }
    </style>
</head>

<body class="login-page">

    <main class="login-box">

        <div class="login-logo text-center">
            <a href="index.php">
                <b>PALM</b>ORA
            </a>

            <span>
                Sistem Informasi Penjualan TBS Kelapa Sawit
            </span>
        </div>

        <div class="card">

            <div class="card-body login-card-body">

                <p class="login-box-msg">
                    Silakan masuk untuk memulai sesi Anda
                </p>

                <?php if ($pesan != "") { ?>
                    <div class="alert alert-danger">
                        <?php echo $pesan; ?>
                    </div>
                <?php } ?>

                <form action="" method="POST">

                    <div class="input-group mb-3">
                        <input
                            type="text"
                            name="tuser"
                            class="form-control"
                            placeholder="Username"
                            required
                        >

                        <div class="input-group-text">
                            <span class="bi bi-person"></span>
                        </div>
                    </div>

                    <div class="input-group mb-3">
                        <input
                            type="password"
                            name="tpass"
                            class="form-control"
                            placeholder="Password"
                            required
                        >

                        <div class="input-group-text">
                            <span class="bi bi-lock-fill"></span>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button
                            type="submit"
                            name="clogin"
                            value="1"
                            class="btn btn-palmora"
                        >
                            <i class="bi bi-box-arrow-in-right me-2"></i>
                            Masuk
                        </button>
                    </div>

                </form>

                <hr>

                <div class="text-center">
                    <p class="mb-1">
                        Belum memiliki akun?
                    </p>

                    <a href="register.php" class="register-link">
                        Daftar Akun Baru
                    </a>
                </div>

            </div>
        </div>

        <div class="login-footer">
            &copy; <?php echo date("Y"); ?> PALMORA.
            All Rights Reserved.
        </div>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/adminlte.js"></script>

</body>
</html>
