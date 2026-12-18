

<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("location: ../login.php");
    exit;
}

require_once '../config.php';
$db = new Database();

// Mengambil seluruh data pengguna
$dataUser = $db->show("users");

if (!is_array($dataUser)) {
    $dataUser = [];
}

// Mengambil seluruh data penjualan
$dataPenjualan = $db->show("penjualan");

if (!is_array($dataPenjualan)) {
    $dataPenjualan = [];
}

// Menghitung jumlah pengguna
$jumlahUser = count($dataUser);

// Menghitung jumlah pemilik kebun
$jumlahPemilik = 0;

foreach ($dataUser as $user) {
    if (strtolower($user['role'] ?? '') == 'pemilik') {
        $jumlahPemilik++;
    }
}

// Menghitung ringkasan penjualan
$jumlahTransaksi = count($dataPenjualan);
$totalBerat = 0;
$totalPendapatan = 0;

foreach ($dataPenjualan as $row) {
    $totalBerat += (float) ($row['berat_tbs'] ?? 0);
    $totalPendapatan += (float) ($row['total_pendapatan'] ?? 0);
}

function aman($nilai) {
    return htmlspecialchars($nilai ?? '', ENT_QUOTES, 'UTF-8');
}

// Menentukan halaman aktif
$halaman = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Admin - PALMORA</title>

    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/adminlte.min.css">

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f7f4;
            color: #26352b;
        }

        .app-sidebar {
            background-color: #164d32 !important;
        }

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

        /* Kartu ringkasan dashboard */
        .info-card {
            background: white;
            padding: 18px;
            border-radius: 10px;
            box-shadow: 0 2px 10px #0000000d;
            height: 100%;
            min-width: 0;
        }

        /* Judul kartu */
        .info-card h6 {
            color: #666;
            font-size: 18px;
            white-space: nowrap;
            line-height: 1.5;
            margin-bottom: 15px;
        }

        /* Angka ringkasan */
        .info-card h3 {
            color: #164d32;
            font-weight: bold;
            font-size: 30px;
            margin-bottom: 0;
        }

        /* Merapatkan jarak antar kotak */
        .row.mt-4 {
            --bs-gutter-x: 10px;
        }

        .row.mt-4 > div {
            padding-left: 5px;
            padding-right: 5px;
        }

        /* Sidebar */
        .sidebar-menu .nav-link {
            color: white;
        }

        .app-sidebar .nav-link.active {
            background-color: #d9e2dc !important;
            color: #164d32 !important;
            border-radius: 5px;
        }

        .app-sidebar .nav-link.active p {
            color: #164d32 !important;
        }
    </style>
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

<div class="app-wrapper">

    <!-- NAVBAR -->
    <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
            <a class="nav-link me-3" data-lte-toggle="sidebar" href="#" role="button" style="font-size:24px; line-height:1; text-decoration:none; color:inherit;">&#9776;</a>


            <span class="navbar-brand fw-bold">
                PALMORA
            </span>

            <div class="d-flex align-items-center ms-auto gap-3">
                <span class="navbar-text">
                    Administrator
                </span>
            </div>

        </div>
    </nav>

    <!-- SIDEBAR -->
    <aside class="app-sidebar shadow">

        <div class="sidebar-brand">
            <span class="brand-text fw-bold text-white">
                PALMORA ADMIN
            </span>
        </div>

        <div class="sidebar-wrapper">
            <nav class="mt-2">
                <ul class="nav sidebar-menu flex-column">

                    <li class="nav-item">
                        <a href="index.php"
                           class="nav-link <?= $halaman == 'index.php' ? 'active' : '' ?>">
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="data_pengguna.php"
                           class="nav-link <?= $halaman == 'data_pengguna.php' ? 'active' : '' ?>">
                            <p>Data Pengguna</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="transaksi_pembelian.php"
                           class="nav-link <?= $halaman == 'transaksi_pembelian.php' ? 'active' : '' ?>">
                            <p>Transaksi Pembelian</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="laporan_pembelian.php"
                           class="nav-link <?= $halaman == 'laporan_pembelian.php' ? 'active' : '' ?>">
                            <p>Laporan Pembelian</p>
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

    <!-- MAIN CONTENT -->
    <main class="app-main">
        <div class="app-content">
            <div class="container-fluid p-4">

                <div class="welcome-card">
                    <h2>Dashboard Admin PALMORA</h2>

                    <p>
                        Selamat datang,
                        <strong><?= aman($_SESSION['nama'] ?? 'Admin') ?></strong>!
                    </p>

                    <p>
                        Kelola data pengguna dan pantau seluruh transaksi
                        penjualan TBS Kelapa Sawit melalui sistem PALMORA.
                    </p>
                </div>

                <!-- RINGKASAN DASHBOARD -->
                <div class="row mt-4">

                    <div class="col-md-2 mb-3">
                        <div class="info-card">
                            <h6>Total Pengguna</h6>
                            <h3><?= $jumlahUser ?></h3>
                        </div>
                    </div>

                    <div class="col-md-2 mb-3">
                        <div class="info-card">
                            <h6>Jumlah Transaksi</h6>
                            <h3><?= $jumlahTransaksi ?></h3>
                        </div>
                    </div>

                    <div class="col-md-2 mb-3">
                        <div class="info-card">
                            <h6>Total Berat TBS</h6>
                            <h3>
                                <?= number_format($totalBerat, 2, ',', '.') ?> Kg
                            </h3>
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <div class="info-card">
                            <h6>Total Pengeluaran Seluruh Pembelian</h6>
                            <h3>
                                Rp<?= number_format($totalPendapatan, 0, ',', '.') ?>
                            </h3>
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
