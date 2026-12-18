
<?php
session_start();

if (!isset($_SESSION['pemilik'])) {
    header("Location: ../login.php");
    exit;
}

require_once __DIR__ . '/../config.php';

$db = new Database();

$id_user = $_SESSION['id_user'];
$pesan = '';
$jenis_pesan = 'success';

$user = $db->get("users", ['id_user' => $id_user]);

if (!$user) {
    die("Data pengguna tidak ditemukan.");
}

// Proses perubahan profil
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Proses hapus foto profil
    if (isset($_POST['hapus_foto'])) {

        $fotoLama = $user['foto'] ?? '';

        $hasil = $db->save(
            "users",
            ['foto' => null],
            ['id_user' => $id_user]
        );

        if ($hasil) {

            // Menghapus file foto lama
            if (
                $fotoLama != '' &&
                strpos($fotoLama, 'assets/uploads/profil/') === 0
            ) {
                $fileFoto = __DIR__ . '/../' . $fotoLama;

                if (is_file($fileFoto)) {
                    unlink($fileFoto);
                }
            }

            echo "<script>
                alert('Foto profil berhasil dihapus!');
                window.location.href = 'profil.php';
            </script>";
            exit;

        } else {
            $pesan = "Foto profil gagal dihapus!";
            $jenis_pesan = 'danger';
        }

    } else {

        $nama = trim($_POST['nama'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $no_telp = trim($_POST['no_telp'] ?? '');

        if ($nama == '' || $email == '') {
            $pesan = "Nama dan email wajib diisi!";
            $jenis_pesan = 'danger';

        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $pesan = "Format email tidak valid!";
            $jenis_pesan = 'danger';

        } else {

            $data = [
                'nama' => $nama,
                'email' => $email,
                'no_telp' => $no_telp
            ];

            // Upload foto profil jika ada
            if (
                isset($_FILES['foto']) &&
                $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE
            ) {

                if ($_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
                    $pesan = "Foto gagal diunggah!";
                    $jenis_pesan = 'danger';

                } else {

                    $allowed = ['jpg', 'jpeg', 'png'];

                    $extension = strtolower(
                        pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION)
                    );

                    $mime = mime_content_type($_FILES['foto']['tmp_name']);

                    $allowedMime = [
                        'image/jpeg',
                        'image/png'
                    ];

                    if (
                        !in_array($extension, $allowed) ||
                        !in_array($mime, $allowedMime)
                    ) {
                        $pesan = "Foto harus berformat JPG, JPEG, atau PNG!";
                        $jenis_pesan = 'danger';

                    } elseif ($_FILES['foto']['size'] > 2 * 1024 * 1024) {
                        $pesan = "Ukuran foto maksimal 2 MB!";
                        $jenis_pesan = 'danger';

                    } else {

                        $folder = __DIR__ . '/../assets/uploads/profil/';

                        if (!is_dir($folder)) {
                            mkdir($folder, 0755, true);
                        }

                        $namaFoto = 'profil_' . $id_user . '_' . time() . '.' . $extension;

                        if (
                            move_uploaded_file(
                                $_FILES['foto']['tmp_name'],
                                $folder . $namaFoto
                            )
                        ) {
                            $data['foto'] = 'assets/uploads/profil/' . $namaFoto;

                        } else {
                            $pesan = "Foto gagal disimpan!";
                            $jenis_pesan = 'danger';
                        }
                    }
                }
            }

            if ($pesan == '') {

                $hasil = $db->save(
                    "users",
                    $data,
                    ['id_user' => $id_user]
                );

                if ($hasil) {

                    $_SESSION['nama'] = $nama;

                    echo "<script>
                        alert('Profil berhasil diperbarui!');
                        window.location.href = 'profil.php';
                    </script>";
                    exit;

                } else {
                    $pesan = "Profil gagal diperbarui!";
                    $jenis_pesan = 'danger';
                }
            }
        }
    }

    $user = $db->get("users", ['id_user' => $id_user]);
}

// Fungsi mengamankan tampilan data
function aman($nilai)
{
    return htmlspecialchars($nilai ?? '', ENT_QUOTES, 'UTF-8');
}

// Mengambil foto profil
$foto = !empty($user['foto'])
    ? '../' . $user['foto']
    : '../assets/img/default-profile.jpg';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PALMORA - Profil</title>

    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/adminlte.min.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #2b3035 !important;
            color: #26352b;
        }

        /* Navbar */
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

        /* Sidebar */
        .app-sidebar {
            background-color: #164d32 !important;
        }

        .app-sidebar .sidebar-brand {
            background-color: #164d32 !important;
        }

        .app-sidebar .brand-link {
            color: #ffffff !important;
            text-decoration: none;
        }

        .app-sidebar .nav-link {
            color: #ffffff !important;
        }

        .app-sidebar .nav-link p {
            color: #ffffff !important;
        }

        .app-sidebar .nav-link:hover {
            background-color: #22633f !important;
            color: #ffffff !important;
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

        /* Card Profil */
        .profile-card {
            background: #ffffff;
            max-width: 850px;
            border-radius: 12px;
            box-shadow: 0 2px 10px #00000020;
            overflow: hidden;
            margin-top: 20px;
        }

        .profile-header {
            padding: 20px 25px;
            border-bottom: 1px solid #eeeeee;
            background: #ffffff;
        }

        .profile-header h5 {
            color: #164d32;
            font-weight: bold;
            margin: 0;
        }

        .profile-body {
            padding: 25px;
            background: #ffffff;
        }

        /* Foto Profil */
        .profile-photo {
            width: 130px;
            height: 130px;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid #e5eee8;
            margin-bottom: 15px;
        }

        /* Form */
        .form-label {
            font-weight: bold;
            color: #26352b;
        }

        .form-control {
            border: 1px solid #ced4da;
            border-radius: 6px;
        }

        .form-control:focus {
            border-color: #164d32;
            box-shadow: 0 0 0 0.2rem #164d3220;
        }

        /* Tombol Simpan */
        .btn-simpan {
            background: #164d32;
            color: #ffffff;
            border: none;
        }

        .btn-simpan:hover {
            background: #103d27;
            color: #ffffff;
        }

        /* Tombol Kembali */
        .btn-secondary {
            background: #6c757d;
            color: #ffffff;
        }

        /* Responsif */
        @media (max-width: 768px) {
            .app-content {
                padding: 15px;
            }

            .profile-body {
                padding: 20px;
            }

            .app-header .navbar-text {
                display: none;
            }
        }
    </style>
</head>

<body class="layout-fixed sidebar-expand-lg">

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
                   style="display: flex;
                          align-items: center;
                          gap: 8px;
                          text-decoration: none;
                          color: #adb5bd !important;">

                    <img
                        src="<?= aman($foto) ?>"
                        alt="Foto Profil"
                        style="width:35px;
                               height:35px;
                               object-fit:cover;
                               border-radius:50%;"
                    >

                    <span style="color:#adb5bd !important;
                                 font-weight:normal;
                                 font-size:15px;">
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

            <div class="container-fluid">

                <h3 class="page-title">Profil</h3>

                <p class="page-description">
                    Lihat dan perbarui informasi profil akun Anda.
                </p>

                <!-- Card Profil -->
                <div class="profile-card">

                    <div class="profile-header">
                        <h5>Data Profil Pemilik Kebun</h5>
                    </div>

                    <div class="profile-body">

                        <?php if ($pesan != ''): ?>
                            <div class="alert alert-<?= aman($jenis_pesan) ?>">
                                <?= aman($pesan) ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST" enctype="multipart/form-data">

                            <!-- Foto Profil -->
                            <div class="text-center mb-4">

                                <img
                                    src="<?= aman($foto) ?>"
                                    class="profile-photo"
                                    alt="Foto Profil"
                                >

                                <div>
                                    <label class="form-label">
                                        Foto Profil
                                    </label>

                                    <input
                                        type="file"
                                        name="foto"
                                        class="form-control"
                                        accept=".jpg,.jpeg,.png"
                                    >

                                    <small class="text-muted">
                                        Format JPG atau PNG, maksimal 2 MB.
                                    </small>

                                    <?php if (!empty($user['foto'])): ?>
                                        <button
                                            type="submit"
                                            name="hapus_foto"
                                            value="1"
                                            class="btn btn-outline-danger btn-sm mt-2"
                                            style="font-size: 11px; padding: 3px 8px;"
                                            onclick="return confirm('Apakah Anda yakin ingin menghapus foto profil?')">
                                            Hapus Foto
                                        </button>
                                    <?php endif; ?>

                                </div>

                            </div>

                            <!-- Nama -->
                            <div class="mb-3">
                                <label class="form-label">
                                    Nama Lengkap
                                </label>

                                <input
                                    type="text"
                                    name="nama"
                                    class="form-control"
                                    value="<?= aman($user['nama']) ?>"
                                    required
                                >
                            </div>

                            <!-- Username -->
                            <div class="mb-3">
                                <label class="form-label">
                                    Username
                                </label>

                                <input
                                    type="text"
                                    class="form-control"
                                    value="<?= aman($user['username']) ?>"
                                    readonly
                                >
                            </div>

                            <!-- Email -->
                            <div class="mb-3">
                                <label class="form-label">
                                    Email
                                </label>

                                <input
                                    type="email"
                                    name="email"
                                    class="form-control"
                                    value="<?= aman($user['email']) ?>"
                                    required
                                >
                            </div>

                            <!-- Nomor Telepon -->
                            <div class="mb-3">
                                <label class="form-label">
                                    Nomor Telepon
                                </label>

                                <input
                                    type="text"
                                    name="no_telp"
                                    class="form-control"
                                    value="<?= aman($user['no_telp']) ?>"
                                >
                            </div>

                            <!-- Tombol -->
                            <button type="submit" class="btn btn-simpan">
                                Simpan Perubahan
                            </button>

                            <a href="index.php" class="btn btn-secondary">
                                Kembali
                            </a>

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
