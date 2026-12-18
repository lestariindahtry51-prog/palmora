
<?php
session_start();

if (!isset($_SESSION['pemilik'])) {
    header("location: ../login.php");
    exit;
}

// Mengambil kata pencarian
$cari = $_GET['cari'] ?? '';

// Fungsi untuk mengamankan tampilan data
function aman($nilai)
{
    return htmlspecialchars($nilai ?? '', ENT_QUOTES, 'UTF-8');
}

// Menghubungkan database
require_once '../config.php';

$db = new Database();

// Mengambil data profil pengguna
$id_user = $_SESSION['id_user'];
$user = $db->get("users", ['id_user' => $id_user]);

if (!$user) {
    die("Data pengguna tidak ditemukan.");
}

$foto = !empty($user['foto'])
    ? '../' . $user['foto']
    : '../assets/img/default-profile.jpg';

// Mengambil data penjualan berdasarkan akun pemilik yang login
$data = $db->getWhere("penjualan", [
    'id_user' => $_SESSION['id_user']
]);

if (!is_array($data)) {
    $data = [];
}

// Melakukan pencarian berdasarkan nama penjual
if ($cari != '') {
    $data = array_filter($data, function ($row) use ($cari) {
        return stripos($row['nama_penjual'] ?? '', $cari) !== false;
    });
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PALMORA - Data Penjualan</title>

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

        /* Navbar sama seperti Laporan Pembelian */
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

        /* Judul halaman */
        .page-title {
            color: #ffffff;
            font-weight: bold;
        }

        .page-description {
            color: #adb5bd;
        }

        /* Card konten */
        .content-card {
            margin-top: 20px;
        }

        .card {
            background: #ffffff;
            color: #26352b;
            border-radius: 10px;
            box-shadow: 0 2px 10px #0000000d;
        }

        .card .card-title {
            color: #164d32;
            font-weight: bold;
        }

        .card-header {
            background: #ffffff;
        }

        /* Tabel */
        .table {
            color: #26352b;
        }

        .table thead th {
            background-color: #e9f2ec;
            color: #164d32;
            vertical-align: middle;
        }

        .table td,
        .table th {
            vertical-align: middle;
        }

        /* Tombol */
        .btn-success {
            background-color: #164d32;
            border-color: #164d32;
        }

        .btn-success:hover {
            background-color: #103d27;
            border-color: #103d27;
        }

        @media print {
            .app-sidebar,
            .app-header,
            .filter-area,
            .no-print {
                display: none !important;
            }

            .app-main {
                margin-left: 0 !important;
            }

            body {
                background: white;
            }

            .container-fluid {
                padding: 0 !important;
            }

            .card {
                box-shadow: none !important;
            }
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
                            <a href="index.php" class="nav-link">
                                <p>Dashboard</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="transaksi_penjualan.php" class="nav-link active">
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
                               onclick="return confirm('Apakah Anda yakin ingin keluar dari PALMORA?')">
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

                    <h3 class="fw-bold page-title">
                        Data Penjualan TBS
                    </h3>

                    <p class="page-description">
                        Berikut adalah riwayat transaksi penjualan TBS kebun Anda.
                    </p>

                    <!-- Card Data Penjualan -->
                    <div class="card card-success card-outline content-card">

                        <div class="card-header">
                            <h3 class="card-title">
                                Data Penjualan TBS
                            </h3>
                        </div>

                        <div class="card-body">

                            <!-- Form Pencarian -->
                            <form method="GET" action="transaksi_penjualan.php" class="mb-3">

                                <div class="input-group">

                                    <input
                                        type="text"
                                        name="cari"
                                        class="form-control"
                                        placeholder="Cari nama penjual..."
                                        value="<?= aman($cari) ?>"
                                    >

                                    <button type="submit" class="btn btn-success">
                                        Cari
                                    </button>

                                    <?php if ($cari != ''): ?>
                                        <a href="transaksi_penjualan.php"
                                           class="btn btn-secondary">
                                            Reset
                                        </a>
                                    <?php endif; ?>

                                </div>

                            </form>

                            <!-- Tabel Penjualan -->
                            <div class="table-responsive">

                                <table class="table table-bordered table-striped table-hover">

                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Tanggal</th>
                                            <th>Nama Penjual</th>
                                            <th>Berat TBS</th>
                                            <th>Harga/kg</th>
                                            <th>Total Pendapatan</th>
                                            <th>Keterangan</th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                        <?php if (count($data) > 0): ?>

                                            <?php $no = 1; ?>

                                            <?php foreach ($data as $row): ?>

                                                <tr>
                                                    <td><?= $no++ ?></td>

                                                    <td>
                                                        <?= aman($row['tanggal']) ?>
                                                    </td>

                                                    <td>
                                                        <?= aman($row['nama_penjual']) ?>
                                                    </td>

                                                    <td>
                                                        <?= number_format((float) $row['berat_tbs'], 2, ',', '.') ?> Kg
                                                    </td>

                                                    <td>
                                                        Rp<?= number_format((float) $row['harga_per_kg'], 0, ',', '.') ?>
                                                    </td>

                                                    <td>
                                                        <strong>
                                                            Rp<?= number_format((float) $row['total_pendapatan'], 0, ',', '.') ?>
                                                        </strong>
                                                    </td>

                                                    <td>
                                                        <?= aman($row['keterangan']) ?>
                                                    </td>
                                                </tr>

                                            <?php endforeach; ?>

                                        <?php else: ?>

                                            <tr>
                                                <td colspan="7" class="text-center">
                                                    Data penjualan tidak ditemukan.
                                                </td>
                                            </tr>

                                        <?php endif; ?>

                                    </tbody>

                                </table>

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
