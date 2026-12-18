
<?php
session_start();

if (!isset($_SESSION['pemilik'])) {
    header("location: ../login.php");
    exit;
}

require_once '../config.php';
$db = new Database();

// Mengambil data profil pengguna
$id_user = $_SESSION['id_user'];
$user = $db->get("users", ['id_user' => $id_user]);

if (!$user) {
    die("Data pengguna tidak ditemukan.");
}

function aman($nilai) {
    return htmlspecialchars($nilai ?? '', ENT_QUOTES, 'UTF-8');
}

$foto = !empty($user['foto'])
    ? '../' . $user['foto']
    : '../assets/img/default-profile.jpg';

// Mengambil transaksi milik pemilik yang sedang login
$dataPenjualan = $db->getWhere("penjualan", [
    'id_user' => $_SESSION['id_user']
]);

if (!is_array($dataPenjualan)) {
    $dataPenjualan = [];
}

// Menghitung jumlah transaksi dan total pendapatan
$jumlahTransaksi = count($dataPenjualan);
$totalPendapatan = 0;
$totalBerat = 0;

foreach ($dataPenjualan as $row) {
    $totalPendapatan += (float) $row['total_pendapatan'];
    $totalBerat += (float) $row['berat_tbs'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PALMORA - Dashboard Pemilik Kebun</title>

    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/adminlte.min.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #2b3035;
            color: #26352b;
        }

        /* Sidebar */
        .app-sidebar {
            background-color: #164d32 !important;
        }

        .app-sidebar .sidebar-brand {
            background-color: #164d32 !important;
        }

        .app-sidebar .brand-text {
            color: white !important;
        }

        .app-sidebar .nav-link {
            color: #d9e2dc;
            transition: 0.2s;
        }

        .app-sidebar .nav-link p {
            color: #d9e2dc;
        }

        .app-sidebar .nav-link:hover {
            background-color: #246541 !important;
            color: white !important;
            border-radius: 5px;
        }

        /* Menu aktif */
        .app-sidebar .nav-link.active {
            background-color: #d9e2dc !important;
            color: #164d32 !important;
            border-radius: 5px;
        }

        .app-sidebar .nav-link.active p {
            color: #164d32 !important;
        }

        /* Navbar sama seperti halaman laporan */
        .app-header {
            background-color: #212529 !important;
            border-bottom: 1px solid #343a40;
        }

        .app-header .navbar-brand {
            color: #ffffff !important;
            font-weight: bold;
        }

        .app-header .navbar-text {
            color: #adb5bd !important;
        }

        .app-header a {
            color: #adb5bd !important;
        }

        .app-header a:hover {
            color: #ffffff !important;
        }

        .app-header img {
            border: 2px solid #d9e2dc;
        }

        /* Konten */
        .app-content {
            padding: 20px;
        }

        .page-title {
            color: #ffffff;
            font-weight: bold;
        }

        .page-description {
            color: #adb5bd;
        }

        /* Welcome Card */
        .welcome-card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            margin-top: 20px;
            box-shadow: 0 2px 10px #0000000d;
        }

        .welcome-card h2 {
            color: #164d32;
            font-weight: bold;
        }

        .welcome-card p {
            color: #666;
            margin-bottom: 0;
        }

        /* Info Card */
        .info-card {
            background: white;
            padding: 22px;
            border-radius: 10px;
            box-shadow: 0 2px 10px #0000000d;
            height: 100%;
        }

        .info-card h6 {
            color: #666;
        }

        .info-card h3 {
            color: #164d32;
            font-weight: bold;
        }
    </style>
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

<div class="app-wrapper">

    <!-- Navbar -->
    <nav class="app-header navbar navbar-expand">
        <div class="container-fluid">
            <a class="nav-link me-3" data-lte-toggle="sidebar" href="#" role="button" style="font-size:24px; line-height:1; text-decoration:none; color:inherit;">&#9776;</a>


            <span class="navbar-brand fw-bold">
                 PALMORA
            </span>

            <div class="d-flex align-items-center ms-auto gap-3">

                <span class="navbar-text">
                    Sistem Informasi Kebun Kelapa Sawit
                </span>

                <a href="profil.php"
                   style="display:flex; align-items:center; gap:8px; text-decoration:none; color:#adb5bd;">

                    <img
                        src="<?= aman($foto) ?>"
                        alt="Foto Profil"
                        style="width:35px; height:35px; object-fit:cover; border-radius:50%;"
                    >

                    <span style="color:#adb5bd; font-size:15px;">
                        Profil
                    </span>

                </a>

            </div>

        </div>
    </nav>

    <!-- Sidebar -->
    <aside class="app-sidebar shadow" data-bs-theme="dark">

        <div class="sidebar-brand">
            <a href="index.php" class="brand-link text-white">
                <span class="brand-text fw-bold">
                    🌴 PALMORA
                </span>
            </a>
        </div>

        <div class="sidebar-wrapper">

            <nav class="mt-2">
                <ul class="nav sidebar-menu flex-column">

                    <li class="nav-item">
                        <a href="index.php" class="nav-link active">
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="transaksi_penjualan.php" class="nav-link">
                            <p>Transaksi Penjualan</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="laporan_penjualan.php" class="nav-link">
                            <p>Laporan Penjualan</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="../logout.php"
                           class="nav-link"
                           onclick="return confirm('Apakah Anda yakin ingin meninggalkan laman ini?')">
                            <p>Keluar</p>
                        </a>
                    </li>

                </ul>
            </nav>

        </div>
    </aside>

    <!-- Main Content -->
    <main class="app-main">

        <div class="app-content">

            <div class="container-fluid p-4">

                <h3 class="page-title">
                    Dashboard Pemilik Kebun
                </h3>

                <p class="page-description">
                    Selamat datang,
                    <?= aman($_SESSION['nama']) ?>.
                    Berikut informasi penjualan TBS kebun Anda.
                </p>

                <!-- Welcome Card -->
                <div class="welcome-card">

                    <h2>
                        Selamat Datang di PALMORA!
                    </h2>

                    <p>
                        Gunakan halaman ini untuk melihat informasi
                        dan aktivitas pengelolaan kebun kelapa sawit.
                    </p>

                </div>

                <!-- Ringkasan Penjualan -->
                <div class="row mt-4">

                    <div class="col-md-4 mb-3">
                        <div class="info-card">
                            <h6>Jumlah Transaksi</h6>
                            <h3>
                                <?= number_format($jumlahTransaksi, 0, ',', '.') ?>
                            </h3>
                            <small class="text-secondary">
                                Total transaksi penjualan
                            </small>
                        </div>
                    </div>

                    <div class="col-md-4 mb-3">
                        <div class="info-card">
                            <h6>Total Berat TBS</h6>
                            <h3>
                                <?= number_format($totalBerat, 2, ',', '.') ?> Kg
                            </h3>
                            <small class="text-secondary">
                                Total berat penjualan
                            </small>
                        </div>
                    </div>

                    <div class="col-md-4 mb-3">
                        <div class="info-card">
                            <h6>Total Pendapatan</h6>
                            <h3>
                                Rp<?= number_format($totalPendapatan, 0, ',', '.') ?>
                            </h3>
                            <small class="text-secondary">
                                Total pendapatan penjualan
                            </small>
                        </div>
                    </div>

                </div>

            </div>

        </div>

    </main>

</div>

<script src="../assets/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/adminlte.min.js"></script>

</body>
</html>
