<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include "../../config/koneksi.php";

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'petugas') {
    header("Location: ../../index.php");
    exit;
}

$pembayaran = mysqli_query($conn, "
    SELECT p.*, s.nama, s.nisn, sp.nominal
    FROM pembayaran p
    JOIN siswa s ON p.id_siswa = s.id_siswa
    JOIN spp sp ON p.id_spp = sp.id_spp
    ORDER BY p.tgl_bayar DESC
");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pembayaran - Petugas</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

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
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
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

        /* Logout beda warna */
        .sidebar .logout {
            color: #ffe0e0;
        }

        .sidebar .logout:hover {
            color: #ffb3b3;
        }

        /* Content */
        .content {
            margin-left: 260px;
            padding: 30px;
        }

        /* Title */
        h2 {
            color: #198754;
        }

        /* Card */
        .card {
            border: none;
            border-radius: 20px;
            background: #ffffffcc;
            backdrop-filter: blur(10px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        /* Table */
        .table thead {
            background-color: #c8f7c5;
            color: #198754;
        }

        .table tbody tr:hover {
            background-color: #e9fbe9;
        }

        /* Badge */
        .badge.bg-success {
            background-color: #28a745 !important;
        }

        .badge.bg-danger {
            background-color: #dc3545 !important;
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

        /* Table align tweak */
        .table td {
            vertical-align: middle;
        }
    </style>
</head>

<body>
    <!-- Sidebar -->
    <aside class="sidebar d-flex flex-column justify-content-between">
        <div>
            <div class="p-4 text-center border-bottom border-light">
                <h4 class="fw-bold mb-0"><i class="bi bi-cash-stack"></i> SPP</h4>
                <small>Petugas Panel</small>
            </div>

            <nav class="mt-4">
                <a href="index.php">🏠 Dashboard</a>
                <a href="transaksi.php">🧾 Entri Pembayaran</a>
                <a href="history_pembayaran.php" class="active">📜 Riwayat Pembayaran</a>
            </nav>
        </div>

        <div class="p-4 border-top border-light">
            <a href="../../logout.php" class="logout d-flex align-items-center">
                <i class="bi bi-box-arrow-right me-2"></i> Logout
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="content">
        <div class="container-fluid">
            <h2 class="fw-semibold text-green text-decoration-none d-flex align-items-center-primary mb-4"><i
                    class="bi bi-journal-check"></i> Riwayat Pembayaran</h2>

            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <p class="text-secondary mb-4">
                        Halaman ini menampilkan seluruh data pembayaran siswa yang telah dicatat oleh petugas.
                    </p>

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle text-center">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Siswa</th>
                                    <th>Bulan</th>
                                    <th>Tahun</th>
                                    <th>Tanggal Bayar</th>
                                    <th>Jumlah Bayar</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1;
                                while ($row = mysqli_fetch_assoc($pembayaran)) { ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td class="text-start px-3"><?= $row['nisn'] ?> - <?= $row['nama'] ?></td>
                                        <td><?= $row['bulan_dibayar'] ?></td>
                                        <td><?= $row['tahun_dibayar'] ?></td>
                                        <td><?= date('d M Y', strtotime($row['tgl_bayar'])) ?></td>
                                        <td class="text-end pe-3">Rp <?= number_format($row['jumlah_bayar'], 0, ',', '.') ?>
                                        </td>
                                        <td>
                                            <?php
                                            $status = ($row['jumlah_bayar'] >= $row['nominal']) ? 'lunas' : 'belum lunas';
                                            ?>
                                            <span class="badge <?= $status == 'lunas' ? 'bg-success' : 'bg-danger' ?>">
                                                <?= ucfirst($status) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="cetak_pembayaran.php?id=<?= $row['id_pembayaran'] ?>" target="_blank"
                                                class="btn btn-sm btn-primary">
                                                <i class="bi bi-printer"></i> Cetak
                                            </a>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>