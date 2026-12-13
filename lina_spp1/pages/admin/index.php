<?php
session_start();

// Cek login
if (!isset($_SESSION['username']) || $_SESSION['level'] != 'administrator') {
    header("Location: ../../index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Administrator - Sistem Pembayaran SPP</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to bottom right, #dcedc8, #fff9c4);
            min-height: 100vh;
        }

        .navbar {
            background: linear-gradient(90deg, #aed581, #fff176);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .navbar-brand {
            font-weight: 700;
            color: #33691e !important;
        }

        .hero {
            background: linear-gradient(90deg, #c5e1a5, #fff59d);
            border-radius: 20px;
            padding: 40px 30px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.05);
        }

        .menu-card {
            transition: all 0.3s ease;
            border: none;
            border-radius: 15px;
            background: white;
            box-shadow: 0 6px 10px rgba(0, 0, 0, 0.06);
        }

        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 16px rgba(0, 0, 0, 0.1);
        }

        .menu-icon {
            font-size: 2.5rem;
            color: #558b2f;
            background: #e6ee9c;
            border-radius: 50%;
            padding: 15px;
        }

        footer {
            background: linear-gradient(90deg, #aed581, #fff176);
            color: #33691e;
            text-align: center;
            padding: 10px;
            margin-top: 50px;
            font-size: 14px;
            box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.05);
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="#"><i class="bi bi-leaf"></i> SPP Admin</a>
            <div class="ms-auto d-flex align-items-center">
                <span class="fw-semibold me-3 text-success">
                    <i class="bi bi-person-circle"></i> <?= $_SESSION['nama_petugas']; ?> (Admin)
                </span>
                <a href="../../logout.php" class="btn btn-success btn-sm">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="container mt-5">
        <div class="hero text-center text-success">
            <h1 class="fw-bold mb-3">Selamat Datang, <?= $_SESSION['nama_petugas']; ?>! 🌿</h1>
            <p class="lead mb-0">
                Anda login sebagai <b>Administrator</b>. Pilih menu di bawah untuk mengelola data Sistem Pembayaran SPP.
            </p>
        </div>
    </section>

    <!-- Menu Cards -->
    <section class="container mt-5">
        <div class="row g-4">
            <div class="col-md-3 col-sm-6">
                <div class="card menu-card text-center p-3">
                    <div class="menu-icon mx-auto mb-3"><i class="bi bi-person-badge"></i></div>
                    <h5 class="fw-semibold text-success">Data Petugas</h5>
                    <p class="small text-muted">Kelola data petugas sekolah</p>
                    <a href="index.php?page=data_petugas" class="btn btn-outline-success btn-sm">Buka</a>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="card menu-card text-center p-3">
                    <div class="menu-icon mx-auto mb-3"><i class="bi bi-people-fill"></i></div>
                    <h5 class="fw-semibold text-success">Data Siswa</h5>
                    <p class="small text-muted">Lihat dan edit data siswa</p>
                    <a href="index.php?page=data_siswa" class="btn btn-outline-success btn-sm">Buka</a>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="card menu-card text-center p-3">
                    <div class="menu-icon mx-auto mb-3"><i class="bi bi-cash-coin"></i></div>
                    <h5 class="fw-semibold text-success">Data Pembayaran</h5>
                    <p class="small text-muted">Riwayat dan transaksi SPP</p>
                    <a href="index.php?page=data_pembayaran" class="btn btn-outline-success btn-sm">Buka</a>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="card menu-card text-center p-3">
                    <div class="menu-icon mx-auto mb-3"><i class="bi bi-building"></i></div>
                    <h5 class="fw-semibold text-success">Data Kelas</h5>
                    <p class="small text-muted">Atur data kelas dan jurusan</p>
                    <a href="index.php?page=data_kelas" class="btn btn-outline-success btn-sm">Buka</a>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="card menu-card text-center p-3">
                    <div class="menu-icon mx-auto mb-3"><i class="bi bi-building"></i></div>
                    <h5 class="fw-semibold text-success">Data Spp</h5>
                    <p class="small text-muted">Atur data kelas dan jurusan</p>
                    <a href="index.php?page=data_spp" class="btn btn-outline-success btn-sm">Buka</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Dynamic Content Area -->
    <section class="container mt-5">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <?php include "../../load.php"; ?>
            </div>
        </div>
    </section>

    <footer>
        © <?= date('Y'); ?> Sistem Pembayaran SPP | SMK Informatika
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>