
<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("location: ../login.php");
    exit;
}

require_once '../config.php';
$db = new Database();

// Mengambil seluruh data pembelian
$dataPembelian = $db->show("penjualan");

if (!is_array($dataPembelian)) {
    $dataPembelian = [];
}

// Filter tanggal
$tanggalAwal = $_GET['tanggal_awal'] ?? '';
$tanggalAkhir = $_GET['tanggal_akhir'] ?? '';

if ($tanggalAwal !== '' && $tanggalAkhir !== '') {
    $dataPembelian = array_filter($dataPembelian, function ($row) use ($tanggalAwal, $tanggalAkhir) {
        $tanggal = $row['tanggal'] ?? '';
        return $tanggal >= $tanggalAwal && $tanggal <= $tanggalAkhir;
    });
} elseif ($tanggalAwal !== '') {
    $dataPembelian = array_filter($dataPembelian, function ($row) use ($tanggalAwal) {
        return ($row['tanggal'] ?? '') >= $tanggalAwal;
    });
} elseif ($tanggalAkhir !== '') {
    $dataPembelian = array_filter($dataPembelian, function ($row) use ($tanggalAkhir) {
        return ($row['tanggal'] ?? '') <= $tanggalAkhir;
    });
}

// Menghitung total pembelian
$totalBerat = 0;
$totalPendapatan = 0;

foreach ($dataPembelian as $row) {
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

    <title>Laporan Pembelian - PALMORA</title>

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

        .content-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-top: 20px;
            box-shadow: 0 2px 10px #0000000d;
        }

        .content-card h3 {
            color: #164d32;
            font-weight: bold;
        }

        .info-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px #0000000d;
            height: 100%;
        }

        .info-card h6 {
            color: #666;
        }

        .info-card h4 {
            color: #164d32;
            font-weight: bold;
        }

        .table thead th {
            background: #164d32;
            color: white;
            white-space: nowrap;
        }

        .app-sidebar .nav-link.active {
            background-color: #d9e2dc !important;
            color: #164d32 !important;
            border-radius: 5px;
        }

        .app-sidebar .nav-link.active p {
            color: #164d32 !important;
        }

        @media print {
            .app-sidebar,
            .app-header,
            .filter-form,
            .no-print {
                display: none !important;
            }

            .app-main {
                margin-left: 0 !important;
            }

            .content-card,
            .info-card {
                box-shadow: none;
                border: 1px solid #ddd;
            }
        }
    </style>
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

<div class="app-wrapper">

    <!-- Navbar -->
    <!-- Navbar -->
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

    <!-- Sidebar -->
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
                        <a href="/PALMORA/Admin/laporan_pembelian.php"
                       class="nav-link <?= $halaman == 'laporan_pembelian.php' ? 'active' : '' ?>">
                        <p>Laporan Pembelian</p>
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

                <div class="content-card">

                    <h3>Laporan Pembelian TBS</h3>
                    <p>Rekap seluruh transaksi pembelian TBS Kelapa Sawit.</p>

                    <!-- Filter Tanggal -->
                    <form method="GET" class="filter-form mt-4 mb-4">
                        <div class="row align-items-end">

                            <div class="col-md-4 mb-2">
                                <label>Tanggal Awal</label>
                                <input type="date"
                                       name="tanggal_awal"
                                       class="form-control"
                                       value="<?= aman($tanggalAwal) ?>">
                            </div>

                            <div class="col-md-4 mb-2">
                                <label>Tanggal Akhir</label>
                                <input type="date"
                                       name="tanggal_akhir"
                                       class="form-control"
                                       value="<?= aman($tanggalAkhir) ?>">
                            </div>

                            <div class="col-md-4 mb-2">
                                <button type="submit" class="btn btn-success">
                                    Tampilkan
                                </button>

                                <a href="laporan_pembelian.php"
                                   class="btn btn-secondary">
                                    Reset
                                </a>
                            </div>

                        </div>
                    </form>

                    <!-- Ringkasan -->
                    <div class="row mb-4">

                        <div class="col-md-4 mb-3">
                            <div class="info-card">
                                <h6>Jumlah Transaksi Pembelian</h6>
                                <h4><?= count($dataPembelian) ?></h4>
                            </div>
                        </div>

                        <div class="col-md-4 mb-3">
                            <div class="info-card">
                                <h6>Total Berat TBS</h6>
                                <h4>
                                    <?= number_format($totalBerat, 2, ',', '.') ?> Kg
                                </h4>
                            </div>
                        </div>

                        <div class="col-md-4 mb-3">
                            <div class="info-card">
                                <h6>Total Pembelian</h6>
                                <h4>
                                    Rp<?= number_format($totalPendapatan, 0, ',', '.') ?>
                                </h4>
                            </div>
                        </div>

                    </div>

                    <!-- Tabel Laporan -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">

                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nomor Nota</th>
                                    <th>Tanggal</th>
                                    <th>Nama Penjual</th>
                                    <th>Berat TBS</th>
                                    <th>Harga/Kg</th>
                                    <th>Total Pembelian</th>
                                    <th>Keterangan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php if (count($dataPembelian) > 0): ?>

                                    <?php $no = 1; ?>

                                    <?php foreach ($dataPembelian as $row): ?>

                                        <tr>
                                            <td><?= $no++ ?></td>

                                            <td>
                                                <?= aman($row['nomor_nota']) ?>
                                            </td>

                                            <td>
                                                <?= aman($row['tanggal']) ?>
                                            </td>

                                            <td>
                                                <?= aman($row['nama_penjual']) ?>
                                            </td>

                                            <td>
                                                <?= number_format((float)$row['berat_tbs'], 2, ',', '.') ?> Kg
                                            </td>

                                            <td>
                                                Rp<?= number_format((float)$row['harga_per_kg'], 0, ',', '.') ?>
                                            </td>

                                            <td>
                                                <strong>
                                                    Rp<?= number_format((float)$row['total_pendapatan'], 0, ',', '.') ?>
                                                </strong>
                                            </td>

                                            <td>
                                                <?= aman($row['keterangan']) ?>
                                            </td>
                                            <td>
                                                <a href="edit_pembelian.php?id=<?= $row['id_penjualan'] ?>"
                                                   class="btn btn-warning btn-sm">
                                                    Edit
                                                </a>

                                                <a href="hapus_pembelian.php?id=<?= $row['id_penjualan'] ?>"
                                                   class="btn btn-danger btn-sm"
                                                   onclick="return confirm('Apakah Anda yakin ingin menghapus transaksi ini?')">
                                                    Hapus
                                                </a>
                                            </td>   
                                        </tr>

                                    <?php endforeach; ?>

                                <?php else: ?>

                                    <tr>
                                        <td colspan="9" class="text-center">
                                            Tidak ada transaksi pada periode tersebut.
                                        </td>
                                    </tr>

                                <?php endif; ?>

                            </tbody>

                        </table>
                    </div>

                    <!-- Cetak -->
                    <div class="mt-3 no-print">
                        <button onclick="window.print()" class="btn btn-success">
                            Cetak Laporan
                        </button>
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
