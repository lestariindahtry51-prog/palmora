<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("location: ../login.php");
    exit;
}

require_once '../config.php';
$db = new Database();

$dataUser = $db->show("users");

if (!is_array($dataUser)) {
    $dataUser = [];
}

function aman($nilai) {
    return htmlspecialchars($nilai ?? '', ENT_QUOTES, 'UTF-8');
}

$halaman = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Pengguna - PALMORA</title>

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

    <!-- Main Content -->
    <main class="app-main">
        <div class="app-content">
            <div class="container-fluid p-4">

                <div class="content-card">

                    <h3>Data Pengguna</h3>

                    <p>
                        Daftar seluruh akun yang terdaftar
                        dalam sistem informasi PALMORA.
                    </p>

                    <div class="table-responsive mt-4">
                        <table class="table table-bordered table-striped">

                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Username</th>
                                    <th>Email</th>
                                    <th>No. Telepon</th>
                                    <th>Role</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php if (count($dataUser) > 0): ?>

                                    <?php $no = 1; ?>

                                    <?php foreach ($dataUser as $user): ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td><?= aman($user['nama']) ?></td>
                                            <td><?= aman($user['username']) ?></td>
                                            <td><?= aman($user['email']) ?></td>
                                            <td><?= aman($user['no_telp']) ?></td>
                                            <td>
                                                <?php if ($user['role'] == 'admin'): ?>
                                                    <span class="badge bg-primary">
                                                        Admin
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge bg-success">
                                                        Pemilik Kebun
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>

                                <?php else: ?>

                                    <tr>
                                        <td colspan="6" class="text-center">
                                            Belum ada data pengguna.
                                        </td>
                                    </tr>

                                <?php endif; ?>
                            </tbody>

                        </table>
                    </div>

                    <p class="mt-3">
                        Total pengguna:
                        <strong><?= count($dataUser) ?> akun</strong>
                    </p>

                </div>

            </div>
        </div>
    </main>

</div>

<script src="../assets/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/adminlte.min.js"></script>

</body>
</html>
