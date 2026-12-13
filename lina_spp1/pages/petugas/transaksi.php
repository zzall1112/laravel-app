<?php
session_start();
include "../../config/koneksi.php";

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'petugas') {
    header("Location: ../../index.php");
    exit;
}

$id_petugas = $_SESSION['id_petugas'];
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi Pembayaran</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #d4f8d4, #fff3a3);
            font-family: 'Segoe UI', sans-serif;
        }

        /* Sidebar */
        .sidebar {
            background: linear-gradient(180deg, #28a745, #6edc7a);
            color: white;
            height: 100vh;
            position: fixed;
            width: 240px;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }

        .sidebar a {
            display: block;
            padding: 12px 20px;
            color: white;
            text-decoration: none;
            border-radius: 10px;
            margin: 6px 10px;
            transition: 0.3s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background-color: rgba(255, 255, 255, 0.25);
        }

        .sidebar .logout {
            color: #ffe0e0;
        }

        .sidebar .logout:hover {
            color: #ffb3b3;
        }

        /* Main Content */
        .main-content {
            margin-left: 260px;
            padding: 40px;
        }

        /* Card */
        .card {
            border: none;
            border-radius: 20px;
            background: #ffffffcc;
            backdrop-filter: blur(10px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        /* Title */
        h2 {
            color: #198754;
        }

        /* Button */
        .btn-primary {
            background: linear-gradient(135deg, #28a745, #6edc7a);
            border: none;
            border-radius: 10px;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #218838, #5cd46b);
        }

        .btn-custom {
            border-radius: 12px;
            padding: 12px;
            font-weight: 600;
        }

        /* Input */
        .form-control,
        .form-select {
            border-radius: 10px;
        }

        label {
            font-weight: 500;
            color: #2f4f2f;
        }
    </style>
</head>

<body>

    <!-- Sidebar -->
    <aside class="sidebar d-flex flex-column justify-content-between">
        <div>
            <div class="p-4 text-center border-bottom border-light">
                <h4 class="fw-bold mb-0">SPP</h4>
                <small>Petugas Panel</small>
            </div>

            <nav class="mt-4">
                <a href="index.php">🏠 Dashboard</a>
                <a href="transaksi.php" class="active">🧾 Entri Pembayaran</a>
                <a href="history_pembayaran.php">📜 Riwayat Pembayaran</a>
            </nav>
        </div>

        <div class="p-4 border-top border-light">
            <a href="../../logout.php" class="logout d-flex align-items-center">
                🚪 <span class="ms-2">Logout</span>
            </a>
        </div>
    </aside>

    <!-- Main -->
    <main class="main-content">
        <div class="container">
            <div class="card p-4 mx-auto" style="max-width: 650px;">
                <h2 class="fw-bold mb-4 text-center">🧾 Entri Transaksi Pembayaran</h2>

                <form action="proses_transaksi.php" method="POST">

                    <div class="mb-3">
                        <label class="form-label">Nama Siswa</label>
                        <select name="id_siswa" class="form-select" required>
                            <option value="">-- Pilih Siswa --</option>
                            <?php
                            $siswa = mysqli_query($conn, "SELECT * FROM siswa");
                            while ($row = mysqli_fetch_assoc($siswa)) {
                                echo "<option value='{$row['id_siswa']}'>{$row['nisn']} - {$row['nama']}</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tanggal Bayar</label>
                        <input type="date" name="tgl_bayar" class="form-control" required>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Bulan</label>
                            <select name="bulan_dibayar" class="form-select">
                                <?php
                                $bulan = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
                                foreach ($bulan as $b) {
                                    echo "<option>$b</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Tahun</label>
                            <input type="number" name="tahun_dibayar" class="form-control" value="<?= date('Y') ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jumlah Bayar</label>
                        <input type="number" name="jumlah_bayar" class="form-control" required>
                    </div>

                    <button class="btn btn-primary w-100 btn-custom">
                        💾 Simpan Pembayaran
                    </button>

                </form>

                <div class="text-center mt-4">
                    <a href="index.php" class="text-secondary text-decoration-none">
                        ⬅ Kembali ke Dashboard
                    </a>
                </div>
            </div>
        </div>
    </main>

</body>
</html>