
<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("location: ../login.php");
    exit;
}

require_once '../config.php';
$db = new Database();

$pesan = '';

// Mengambil data pemilik kebun
$dataPemilik = $db->show("users");

if (!is_array($dataPemilik)) {
    $dataPemilik = [];
}

// Mengambil data pengguna yang memiliki role pemilik
$pemilik = [];

foreach ($dataPemilik as $user) {
    if (strtolower($user['role'] ?? '') == 'pemilik') {
        $pemilik[] = $user;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id_user = $_POST['id_user'] ?? '';
    $nomor_nota = trim($_POST['nomor_nota'] ?? '');
    $tanggal = $_POST['tanggal'] ?? '';
    $nama_penjual = trim($_POST['nama_penjual'] ?? '');
    $berat_input = $_POST['berat_tbs'] ?? '';
    $harga_input = trim($_POST['harga_per_kg'] ?? '');
    $keterangan = trim($_POST['keterangan'] ?? '');

    // Validasi pemilik kebun
    $pemilikValid = false;

    foreach ($pemilik as $user) {
        if ((string)$user['id_user'] === (string)$id_user) {
            $pemilikValid = true;
            break;
        }
    }

    if (!$pemilikValid) {
        $pesan = 'Silakan pilih pemilik kebun yang valid!';
    }

    // Validasi berat TBS
    elseif (!is_numeric($berat_input) || (float)$berat_input <= 0) {
        $pesan = 'Berat TBS harus berupa angka lebih dari 0!';
    }

    // Validasi harga per Kg
    elseif (!preg_match('/^[0-9]+$/', $harga_input) || (int)$harga_input <= 0) {
        $pesan = 'Harga per Kg harus diisi dengan angka Rupiah, contoh 2500!';
    }

    elseif ($tanggal == '' || $nama_penjual == '') {
        $pesan = 'Tanggal dan nama penjual wajib diisi!';
    }

    else {

        $berat_tbs = (float)$berat_input;
        $harga_per_kg = (int)$harga_input;

        // Menghitung total pembelian
        $total_pendapatan = $berat_tbs * $harga_per_kg;

        $data = [
            'id_user' => $id_user,
            'nomor_nota' => $nomor_nota,
            'tanggal' => $tanggal,
            'nama_penjual' => $nama_penjual,
            'berat_tbs' => $berat_tbs,
            'harga_per_kg' => $harga_per_kg,
            'total_pendapatan' => $total_pendapatan,
            'keterangan' => $keterangan
        ];

        try {
            $db->insert("penjualan", $data);

            echo "<script>
                alert('Transaksi pembelian berhasil ditambahkan!');
                window.location.href = 'transaksi_pembelian.php';
            </script>";
            exit;

        } catch (PDOException $e) {
            $pesan = 'Data gagal disimpan. Periksa kembali data yang dimasukkan.';
        }
    }
}

function aman($nilai) {
    return htmlspecialchars($nilai ?? '', ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PALMORA - Transaksi Pembelian</title>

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

        /* Sidebar mengikuti halaman laporan */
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

        /* Navbar mengikuti halaman laporan */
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

        .app-content {
            padding: 20px;
        }

        /* Card putih seperti laporan */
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

        .page-description {
            color: #26352b;
            margin-bottom: 25px;
        }

        .form-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 10px #0000000d;
            overflow: hidden;
        }

        .form-card-header {
            padding: 20px 25px;
            border-bottom: 1px solid #eee;
        }

        .form-card-header h5 {
            color: #164d32;
            font-weight: bold;
            margin: 0;
        }

        .form-card-body {
            padding: 25px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
            color: #333;
        }

        .form-control {
            border-radius: 7px;
            padding: 10px 12px;
            min-height: 42px;
        }

        .form-control:focus {
            border-color: #198754;
            box-shadow: 0 0 0 0.15rem rgba(25, 135, 84, 0.15);
        }

        textarea.form-control {
            min-height: 100px;
        }

        .input-group-text {
            background: #e9f2ec;
            color: #164d32;
            font-weight: bold;
        }

        .form-text {
            color: #777;
            font-size: 13px;
            margin-top: 6px;
        }

        .form-card-footer {
            padding: 18px 25px;
            border-top: 1px solid #eee;
            background: #fff;
        }

        .btn-simpan {
            background: #164d32;
            color: white;
            border-radius: 7px;
            padding: 10px 20px;
        }

        .btn-simpan:hover {
            background: #103d27;
            color: white;
        }

        .btn-kembali {
            background: #e9ecef;
            color: #333;
            border-radius: 7px;
            padding: 10px 20px;
        }

        .btn-kembali:hover {
            background: #d8dcdf;
            color: #333;
        }

        .alert {
            border-radius: 7px;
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
    <nav class="app-header navbar navbar-expand">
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
                        <a href="index.php" class="nav-link">
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="data_pengguna.php" class="nav-link">
                            <p>Data Pengguna</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="transaksi_pembelian.php"
                           class="nav-link active">
                            <p>Transaksi Pembelian</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="/PALMORA/Admin/laporan_pembelian.php"
                           class="nav-link">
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

                    <h3>Transaksi Pembelian TBS</h3>

                    <p class="page-description">
                        Masukkan informasi transaksi pembelian TBS kelapa sawit.
                    </p>

                    <!-- Form Transaksi Pembelian -->
                    <div class="form-card">

                        <div class="form-card-header">
                            <h5>Form Transaksi Pembelian</h5>
                        </div>

                        <form method="POST">

                            <div class="form-card-body">

                                <?php if ($pesan != ''): ?>
                                    <div class="alert alert-danger">
                                        <?= aman($pesan) ?>
                                    </div>
                                <?php endif; ?>

                                <div class="form-group">
                                    <label>Pemilik Kebun</label>

                                    <select name="id_user" class="form-control" required>
                                        <option value="">-- Pilih Pemilik Kebun --</option>

                                        <?php foreach ($pemilik as $user): ?>
                                            <option
                                                value="<?= aman($user['id_user']) ?>"
                                                <?= (string)($_POST['id_user'] ?? '') === (string)$user['id_user'] ? 'selected' : '' ?>
                                            >
                                                <?= aman($user['nama']) ?>
                                            </option>
                                        <?php endforeach; ?>

                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Nomor Nota</label>

                                    <input
                                        type="text"
                                        name="nomor_nota"
                                        class="form-control"
                                        placeholder="Masukkan nomor nota"
                                        value="<?= aman($_POST['nomor_nota'] ?? '') ?>"
                                    >
                                </div>

                                <div class="form-group">
                                    <label>Tanggal Penjualan</label>

                                    <input
                                        type="date"
                                        name="tanggal"
                                        class="form-control"
                                        value="<?= aman($_POST['tanggal'] ?? date('Y-m-d')) ?>"
                                        required
                                    >
                                </div>

                                <div class="form-group">
                                    <label>Nama Penjual</label>

                                    <input
                                        type="text"
                                        name="nama_penjual"
                                        class="form-control"
                                        placeholder="Masukkan nama penjual"
                                        value="<?= aman($_POST['nama_penjual'] ?? '') ?>"
                                        required
                                    >
                                </div>

                                <div class="form-group">
                                    <label>Berat TBS (Kg)</label>

                                    <input
                                        type="number"
                                        name="berat_tbs"
                                        class="form-control"
                                        step="0.01"
                                        min="0.01"
                                        placeholder="Contoh: 1000"
                                        value="<?= aman($_POST['berat_tbs'] ?? '') ?>"
                                        required
                                    >

                                    <div class="form-text">
                                        Berat TBS boleh menggunakan angka desimal.
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label>Harga per Kg (Rp)</label>

                                    <div class="input-group">
                                        <span class="input-group-text">Rp</span>

                                        <input
                                            type="text"
                                            name="harga_per_kg"
                                            class="form-control"
                                            inputmode="numeric"
                                            pattern="[0-9]+"
                                            placeholder="Contoh: 2500"
                                            value="<?= aman($_POST['harga_per_kg'] ?? '') ?>"
                                            required
                                        >
                                    </div>

                                    <div class="form-text">
                                        Masukkan angka Rupiah tanpa titik atau koma. Contoh: 2500.
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label>Keterangan</label>

                                    <textarea
                                        name="keterangan"
                                        class="form-control"
                                        rows="4"
                                        placeholder="Masukkan keterangan jika diperlukan"
                                    ><?= aman($_POST['keterangan'] ?? '') ?></textarea>
                                </div>

                            </div>

                            <div class="form-card-footer">

                                <button type="submit" class="btn btn-simpan">
                                    <i class="bi bi-save"></i>
                                    Simpan
                                </button>

                                <a href="index.php" class="btn btn-kembali">
                                    Kembali
                                </a>

                            </div>

                        </form>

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
