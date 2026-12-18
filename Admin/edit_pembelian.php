
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['admin']) || ($_SESSION['role'] ?? '') != 'admin') {
    header("Location: ../login.php");
    exit;
}

require_once __DIR__ . '/../config.php';

$db = new Database();
$pesan = '';

$id = $_GET['id'] ?? '';

if ($id == '' || !is_numeric($id)) {
    header("Location: laporan_pembelian.php");
    exit;
}

// Mengambil data transaksi
$dataPenjualan = $db->show("penjualan");
$data = null;

foreach ($dataPenjualan as $row) {
    if ((string)$row['id_penjualan'] === (string)$id) {
        $data = $row;
        break;
    }
}

if (!$data) {
    echo "<script>
        alert('Data transaksi tidak ditemukan!');
        window.location.href='laporan_pembelian.php';
    </script>";
    exit;
}

// Mengambil data pemilik kebun
$dataUser = $db->show("users");
$pemilik = [];

foreach ($dataUser as $user) {
    if (strtolower($user['role'] ?? '') == 'pemilik') {
        $pemilik[] = $user;
    }
}

// Proses update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id_user = $_POST['id_user'] ?? '';
    $nomor_nota = trim($_POST['nomor_nota'] ?? '');
    $tanggal = $_POST['tanggal'] ?? '';
    $nama_penjual = trim($_POST['nama_penjual'] ?? '');
    $berat_input = $_POST['berat_tbs'] ?? '';
    $harga_input = trim($_POST['harga_per_kg'] ?? '');
    $keterangan = trim($_POST['keterangan'] ?? '');

    $pemilikValid = false;

    foreach ($pemilik as $user) {
        if ((string)$user['id_user'] === (string)$id_user) {
            $pemilikValid = true;
            break;
        }
    }

    if (!$pemilikValid) {
        $pesan = 'Silakan pilih pemilik kebun yang valid!';
    } elseif (!is_numeric($berat_input) || (float)$berat_input <= 0) {
        $pesan = 'Berat TBS harus berupa angka lebih dari 0!';
    } elseif (!preg_match('/^[0-9]+$/', $harga_input) || (int)$harga_input <= 0) {
        $pesan = 'Harga per Kg harus berupa angka lebih dari 0!';
    } elseif ($tanggal == '' || $nama_penjual == '') {
        $pesan = 'Tanggal dan nama penjual wajib diisi!';
    } else {

        $berat_tbs = (float)$berat_input;
        $harga_per_kg = (int)$harga_input;
        $total_pendapatan = $berat_tbs * $harga_per_kg;

        $update = [
            'id_user' => $id_user,
            'nomor_nota' => $nomor_nota,
            'tanggal' => $tanggal,
            'nama_penjual' => $nama_penjual,
            'berat_tbs' => $berat_tbs,
            'harga_per_kg' => $harga_per_kg,
            'total_pendapatan' => $total_pendapatan,
            'keterangan' => $keterangan
        ];

        $hasil = $db->save(
            "penjualan",
            $update,
            ['id_penjualan' => $id]
        );

        if ($hasil == 1) {
            echo "<script>
                alert('Data pembelian berhasil diperbarui!');
                window.location.href='laporan_pembelian.php';
            </script>";
            exit;
        } else {
            $pesan = 'Data gagal diperbarui!';
        }
    }

    // Mempertahankan nilai input jika validasi gagal
    $data = array_merge($data, $_POST);
}

function aman($nilai) {
    return htmlspecialchars($nilai ?? '', ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Pembelian - PALMORA</title>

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

        .form-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-top: 20px;
            box-shadow: 0 2px 10px #0000000d;
            max-width: 900px;
        }

        h3, h5 {
            color: #164d32;
            font-weight: bold;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            font-weight: bold;
            margin-bottom: 7px;
        }

        .form-control {
            border-radius: 7px;
            min-height: 42px;
        }

        .btn-simpan {
            background: #164d32;
            color: white;
        }

        .btn-simpan:hover {
            background: #103d27;
            color: white;
        }

        .app-sidebar .nav-link.active {
            background: #d9e2dc !important;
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

    <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
            <a class="nav-link me-3" data-lte-toggle="sidebar" href="#" role="button" style="font-size:24px; line-height:1; text-decoration:none; color:inherit;">&#9776;</a>

            <span class="navbar-brand fw-bold" style="color:#164d32;">
                PALMORA
            </span>
            <span class="ms-auto">Administrator</span>
        </div>
    </nav>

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
                        <a href="transaksi_pembelian.php" class="nav-link">
                            <p>Transaksi Pembelian</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="laporan_pembelian.php" class="nav-link active">
                            <p>Laporan Pembelian</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="../logout.php" class="nav-link">
                            <p>Keluar</p>
                        </a>
                    </li>

                </ul>
            </nav>
        </div>
    </aside>

    <main class="app-main">
        <div class="app-content">
            <div class="container-fluid p-4">

                <h3>Edit Transaksi Pembelian TBS</h3>
                <p>Perbarui informasi transaksi pembelian TBS kelapa sawit.</p>

                <div class="form-card">

                    <h5 class="mb-4">Form Edit Pembelian</h5>

                    <?php if ($pesan != ''): ?>
                        <div class="alert alert-danger">
                            <?= aman($pesan) ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST">

                        <div class="form-group">
                            <label>Pemilik Kebun</label>
                            <select name="id_user" class="form-control" required>
                                <option value="">-- Pilih Pemilik Kebun --</option>

                                <?php foreach ($pemilik as $user): ?>
                                    <option
                                        value="<?= aman($user['id_user']) ?>"
                                        <?= (string)$data['id_user'] === (string)$user['id_user'] ? 'selected' : '' ?>>
                                        <?= aman($user['nama']) ?>
                                    </option>
                                <?php endforeach; ?>

                            </select>
                        </div>

                        <div class="form-group">
                            <label>Nomor Nota</label>
                            <input type="text" name="nomor_nota"
                                class="form-control"
                                value="<?= aman($data['nomor_nota']) ?>">
                        </div>

                        <div class="form-group">
                            <label>Tanggal Penjualan</label>
                            <input type="date" name="tanggal"
                                class="form-control"
                                value="<?= aman($data['tanggal']) ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Nama Penjual</label>
                            <input type="text" name="nama_penjual"
                                class="form-control"
                                value="<?= aman($data['nama_penjual']) ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Berat TBS (Kg)</label>
                            <input type="number" name="berat_tbs"
                                class="form-control" step="0.01" min="0.01"
                                value="<?= aman($data['berat_tbs']) ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Harga per Kg (Rp)</label>
                            <input type="text" name="harga_per_kg"
                                class="form-control" inputmode="numeric"
                                pattern="[0-9]+"
                                value="<?= aman($data['harga_per_kg']) ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Keterangan</label>
                            <textarea name="keterangan"
                                class="form-control" rows="4"><?= aman($data['keterangan']) ?></textarea>
                        </div>

                        <button type="submit" class="btn btn-simpan">
                            Simpan Perubahan
                        </button>

                        <a href="laporan_pembelian.php" class="btn btn-secondary">
                            Kembali
                        </a>

                    </form>
                </div>

            </div>
        </div>
    </main>

</div>

<script src="../assets/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/adminlte.min.js"></script>

</body>
</html>
