<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'petugas') {
    header("Location: ../../index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Petugas</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #a8e6cf, #dcedc1, #fff9c4, #f0f4c3);
            background-size: 300% 300%;
            animation: gradientMove 12s ease infinite;
            min-height: 100vh;
        }

        @keyframes gradientMove {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        .navbar {
            background: linear-gradient(90deg, #81c784, #fff176);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            font-weight: 700;
            color: #33691e !important;
        }

        .nav-link {
            color: #33691e !important;
            font-weight: 500;
        }

        .nav-link:hover {
            color: #558b2f !important;
        }

        .card {
            background: rgba(255, 255, 255, 0.8);
            border: none;
            border-radius: 16px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
        }

        .card h2 {
            color: #33691e;
        }

        .btn-custom {
            font-weight: 600;
            border: none;
            border-radius: 10px;
            transition: transform 0.3s ease;
        }

        .btn-custom:hover {
            transform: scale(1.05);
        }

        footer {
            text-align: center;
            padding: 15px;
            color: #33691e;
            font-weight: 500;
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="#">💚 SPP Petugas</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon text-dark"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav gap-3">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">🏠 Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="transaksi.php">🧾 Data Pembayaran</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="history_pembayaran.php">📜 History</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-danger fw-semibold" href="../../logout.php">🚪 Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Konten Utama -->
    <div class="container py-5">
        <div class="text-center mb-5">
            <h1 class="fw-bold text-success">Selamat Datang, <?php echo $_SESSION['nama_petugas']; ?> 👋</h1>
            <p class="text-muted">Anda login sebagai <strong><?php echo $_SESSION['level']; ?></strong>.
                Gunakan menu di atas untuk mengelola pembayaran SPP.</p>
        </div>

        <div class="row justify-content-center g-4">
            <div class="col-md-4">
                <div class="card p-4 text-center">
                    <h2 class="fs-5 mb-3">🧾 Entri Pembayaran</h2>
                    <a href="transaksi.php" class="btn btn-success btn-custom w-100">Buka Halaman</a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card p-4 text-center">
                    <h2 class="fs-5 mb-3">📜 History Pembayaran</h2>
                    <a href="history_pembayaran.php" class="btn btn-warning btn-custom w-100">Lihat History</a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card p-4 text-center">
                    <h2 class="fs-5 mb-3">🚪 Logout</h2>
                    <a href="../../logout.php" class="btn btn-danger btn-custom w-100">Keluar Sekarang</a>
                </div>
            </div>
        </div>
    </div>

    <footer class="mt-auto">
        © <?php echo date('Y'); ?> Sistem Pembayaran SPP | SMK Informatika
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>