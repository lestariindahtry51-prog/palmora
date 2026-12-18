
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PALMORA - Sistem Informasi Penjualan TBS</title>

    <link rel="stylesheet" href="assets/css/bootstrap.min.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, sans-serif;
            color: white;

            /* Gambar latar belakang perkebunan kelapa sawit */
            background:
                linear-gradient(
                    rgba(10, 45, 27, 0.72),
                    rgba(10, 45, 27, 0.72)
                ),
                url('assets/img/background-palm.jpg');

            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }

        .navbar {
            padding: 18px 7%;
            background: rgba(0, 0, 0, 0.25);
        }

        .navbar-brand {
            color: white;
            font-size: 25px;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .navbar-brand:hover {
            color: #d5e8da;
        }

        .navbar-text {
            color: #e0eee4;
        }

        .halaman-awal {
            min-height: 85vh;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 40px 20px;
        }

        .konten {
            max-width: 800px;
        }

        .label {
            display: inline-block;
            padding: 10px 20px;
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 6px;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 25px;
        }

        h1 {
            font-size: 58px;
            font-weight: bold;
            letter-spacing: 3px;
            margin-bottom: 15px;
            text-shadow: 2px 3px 8px rgba(0, 0, 0, 0.4);
        }

        .deskripsi {
            font-size: 18px;
            line-height: 1.8;
            color: #e0eee4;
            margin-bottom: 35px;
        }

        .tombol {
            display: inline-block;
            padding: 13px 35px;
            margin: 8px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-login {
            background: white;
            color: #164d32;
        }

        .btn-login:hover {
            background: #e0eee4;
            color: #164d32;
            transform: translateY(-3px);
        }

        .btn-daftar {
            border: 2px solid white;
            color: white;
        }

        .btn-daftar:hover {
            background: white;
            color: #164d32;
            transform: translateY(-3px);
        }

        footer {
            text-align: center;
            padding: 20px;
            color: #d5e8da;
            font-size: 13px;
            background: rgba(0, 0, 0, 0.2);
        }

        @media (max-width: 600px) {
            h1 {
                font-size: 38px;
            }

            .deskripsi {
                font-size: 15px;
            }

            .navbar-text {
                display: none;
            }

            .halaman-awal {
                min-height: 80vh;
            }
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="container-fluid">
            <a href="index.php" class="navbar-brand">
                🌴 PALMORA
            </a>

            <span class="navbar-text">
                Sistem Informasi Penjualan TBS Kelapa Sawit
            </span>
        </div>
    </nav>

    <!-- Halaman Utama -->
    <main class="halaman-awal">
        <div class="konten">

            <div class="label">
                SELAMAT DATANG DI PALMORA
            </div>

            <h1>PALMORA</h1>

            <p class="deskripsi">
                Sistem Informasi Penjualan Tandan Buah Segar (TBS)
                Kelapa Sawit untuk membantu pengelolaan data penjualan,
                pemantauan transaksi, dan informasi pendapatan kebun.
            </p>

            <div>
                <a href="login.php" class="tombol btn-login">
                    Login
                </a>

                <a href="register.php" class="tombol btn-daftar">
                    Daftar
                </a>
            </div>

        </div>
    </main>

    <!-- Footer -->
    <footer>
        &copy; <?php echo date('Y'); ?> PALMORA.
        Sistem Informasi Penjualan TBS Kelapa Sawit.
    </footer>

</body>
</html>
