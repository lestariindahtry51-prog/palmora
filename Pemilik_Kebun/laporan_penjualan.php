
<?php
session_start();

// Memastikan pengguna login sebagai pemilik kebun
if (!isset($_SESSION['pemilik']) || $_SESSION['role'] != 'pemilik') {
    header("Location: ../login.php");
    exit;
}

require_once '../config.php';

$db = new Database();

// Fungsi keamanan
function aman($nilai) {
    return htmlspecialchars($nilai ?? '', ENT_QUOTES, 'UTF-8');
}

// Mengambil data pengguna
$id_user = $_SESSION['id_user'];
$user = $db->get("users", ['id_user' => $id_user]);

if (!$user) {
    die("Data pengguna tidak ditemukan.");
}

$foto = !empty($user['foto'])
    ? '../' . $user['foto']
    : '../assets/img/default-profile.jpg';

// Mengambil filter tanggal
$tanggal_awal = $_GET['tanggal_awal'] ?? '';
$tanggal_akhir = $_GET['tanggal_akhir'] ?? '';

// Mengambil transaksi milik pemilik yang sedang login
$dataPenjualan = $db->getWhere("penjualan", [
    'id_user' => $id_user
]);

if (!is_array($dataPenjualan)) {
    $dataPenjualan = [];
}

// Filter berdasarkan tanggal
if ($tanggal_awal != '' || $tanggal_akhir != '') {
    $dataPenjualan = array_filter($dataPenjualan, function ($row) use ($tanggal_awal, $tanggal_akhir) {
        $tanggal = $row['tanggal'] ?? '';

        if ($tanggal_awal != '' && $tanggal < $tanggal_awal) {
            return false;
        }

        if ($tanggal_akhir != '' && $tanggal > $tanggal_akhir) {
            return false;
        }

        return true;
    });
}

// Mengurutkan transaksi berdasarkan tanggal terbaru
usort($dataPenjualan, function ($a, $b) {
    return strcmp($b['tanggal'] ?? '', $a['tanggal'] ?? '');
});

// Menghitung ringkasan laporan
$jumlahTransaksi = count($dataPenjualan);
$totalBerat = 0;
$totalPendapatan = 0;

foreach ($dataPenjualan as $row) {
    $totalBerat += (float) ($row['berat_tbs'] ?? 0);
    $totalPendapatan += (float) ($row['total_pendapatan'] ?? 0);
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PALMORA - Laporan Penjualan</title>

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

        /* Sidebar sama seperti halaman sebelumnya */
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

        .app-sidebar .nav-link.active {
            background-color: #d9e2dc !important;
            color: #164d32 !important;
            border-radius: 5px;
        }

        .app-sidebar .nav-link.active p {
            color: #164d32 !important;
        }

        /* Navbar charcoal gelap */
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

        /* Judul dan keterangan di atas card */
        .page-title {
            color: #ffffff;
            font-weight: bold;
        }

        .page-description {
            color: #adb5bd;
        }

        /* Ringkasan */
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

        .content-card {
            margin-top: 20px;
        }

        /* Card laporan tetap putih */
        .card {
            background: #ffffff;
            color: #26352b;
        }

        .card .card-title {
            color: #164d32;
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

            .card,
            .info-card {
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
                        <a href="transaksi_penjualan.php" class="nav-link">
                            <p>Transaksi Penjualan</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="laporan_penjualan.php" class="nav-link active">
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
                    Laporan Penjualan
                </h3>

                <p class="text-secondary page-description">
                    Laporan transaksi penjualan TBS kebun Anda.
                </p>

                <!-- Ringkasan Laporan -->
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

                <!-- Filter Laporan -->
                <div class="card card-success card-outline content-card filter-area">

                    <div class="card-header">
                        <h3 class="card-title">
                            Filter Laporan
                        </h3>
                    </div>

                    <div class="card-body">

                        <form method="GET" action="laporan_penjualan.php">

                            <div class="row">

                                <div class="col-md-4 mb-3">
                                    <label>Tanggal Awal</label>
                                    <input
                                        type="date"
                                        name="tanggal_awal"
                                        class="form-control"
                                        value="<?= aman($tanggal_awal) ?>"
                                    >
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label>Tanggal Akhir</label>
                                    <input
                                        type="date"
                                        name="tanggal_akhir"
                                        class="form-control"
                                        value="<?= aman($tanggal_akhir) ?>"
                                    >
                                </div>

                                <div class="col-md-4 mb-3 d-flex align-items-end gap-2">

                                    <button type="submit" class="btn btn-success">
                                        Tampilkan
                                    </button>

                                    <a href="laporan_penjualan.php"
                                       class="btn btn-secondary">
                                        Reset
                                    </a>

                                </div>

                            </div>

                        </form>

                    </div>
                </div>

                <!-- Tabel Laporan -->
                <div class="card card-success card-outline content-card">

                    <div class="card-header">
                        <h3 class="card-title">
                            Data Laporan Penjualan
                        </h3>

                        <div class="card-tools no-print">
                            <button onclick="window.print()"
                                    class="btn btn-success btn-sm">
                                Cetak Laporan
                            </button>
                        </div>
                    </div>

                    <div class="card-body">

                        <div class="mb-3">
                            <strong>Nama Pemilik:</strong>
                            <?= aman($user['nama']) ?>
                            <br>

                            <strong>Periode:</strong>
                            <?= $tanggal_awal != '' ? aman($tanggal_awal) : 'Semua tanggal' ?>
                            s/d
                            <?= $tanggal_akhir != '' ? aman($tanggal_akhir) : 'Semua tanggal' ?>
                        </div>

                        <div class="table-responsive">

                            <table class="table table-bordered table-striped table-hover">

                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nomor Nota</th>
                                        <th>Tanggal</th>
                                        <th>Nama Penjual</th>
                                        <th>Berat TBS</th>
                                        <th>Harga/Kg</th>
                                        <th>Total Pendapatan</th>
                                        <th>Keterangan</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <?php if ($jumlahTransaksi > 0): ?>

                                        <?php $no = 1; ?>

                                        <?php foreach ($dataPenjualan as $row): ?>

                                            <tr>
                                                <td><?= $no++ ?></td>

                                                <td>
                                                    <?= aman($row['nomor_nota'] ?? '-') ?>
                                                </td>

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
                                            <td colspan="8" class="text-center">
                                                Tidak ada data penjualan pada periode ini.
                                            </td>
                                        </tr>

                                    <?php endif; ?>

                                </tbody>

                                <?php if ($jumlahTransaksi > 0): ?>
                                <tfoot>
                                    <tr>
                                        <th colspan="4" class="text-end">
                                            Total
                                        </th>

                                        <th>
                                            <?= number_format($totalBerat, 2, ',', '.') ?> Kg
                                        </th>

                                        <th>-</th>

                                        <th>
                                            Rp<?= number_format($totalPendapatan, 0, ',', '.') ?>
                                        </th>

                                        <th>-</th>
                                    </tr>
                                </tfoot>
                                <?php endif; ?>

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
