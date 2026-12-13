<?php
session_start();
include "../../config/koneksi.php";

// Pastikan koneksi berhasil
if (!$conn) {
  die("Koneksi ke database gagal: " . mysqli_connect_error());
}

// Pastikan siswa sudah login
if (!isset($_SESSION['nisn'])) {
  header("Location: ../../login.php");
  exit;
}

$nisn = $_SESSION['nisn'];

// Query data pembayaran siswa
$query = "
SELECT pembayaran.*, siswa.nama, siswa.nisn
FROM pembayaran
JOIN siswa ON pembayaran.id_siswa = siswa.id_siswa
WHERE siswa.nisn = '$nisn'
ORDER BY pembayaran.tgl_bayar DESC
";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Riwayat Pembayaran</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(to bottom right, #e6f0ff, #bcd4ff);
      min-height: 100vh;
    }

    .card {
      border-radius: 1rem;
      overflow: hidden;
    }

    .table thead {
      background-color: #0d6efd;
      color: white;
    }

    .table tbody tr:hover {
      background-color: #f1f5ff;
    }
  </style>
</head>

<body class="d-flex justify-content-center align-items-start py-5 px-3">

  <div class="container bg-white shadow-lg rounded-4 p-4" style="max-width: 1100px;">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4">
      <h2 class="fw-bold text-primary d-flex align-items-center gap-2 mb-0">
        💰 Riwayat Pembayaran SPP
      </h2>
      <a href="dashboard.php" class="btn btn-dark fw-semibold">
        ← Kembali ke Dashboard
      </a>
    </div>

    <!-- Tabel -->
    <div class="card border-0 shadow-sm">
      <div class="card-header bg-primary text-white fw-semibold fs-5">
        Daftar Pembayaran
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-bordered table-hover align-middle mb-0 text-center">
            <thead>
              <tr>
                <th>No</th>
                <th>Tanggal Bayar</th>
                <th>Bulan</th>
                <th>Tahun</th>
                <th>Nominal SPP</th>
                <th>Jumlah Bayar</th>
                <th>Petugas</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $no = 1;
              if ($result && mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                  $statusClass = strtolower($row['status']) === 'lunas'
                    ? 'bg-success'
                    : 'bg-warning text-dark';

                  echo "
                      <tr>
                          <td>{$no}</td>
                          <td>{$row['tgl_bayar']}</td>
                          <td>{$row['bulan_dibayar']}</td>
                          <td>{$row['tahun_dibayar']}</td>
                          <td>Rp " . number_format($row['nominal'], 0, ',', '.') . "</td>
                          <td>Rp " . number_format($row['jumlah_bayar'], 0, ',', '.') . "</td>
                          <td>{$row['nama_petugas']}</td>
                          <td><span class='badge $statusClass px-3 py-2'>{$row['status']}</span></td>
                      </tr>";
                  $no++;
                }
              } else {
                echo "<tr><td colspan='8' class='py-4 text-muted fst-italic'>Belum ada riwayat pembayaran.</td></tr>";
              }
              ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>