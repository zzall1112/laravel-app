<?php
session_start();
include "../../config/koneksi.php";

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'petugas') {
  header("Location: ../../index.php");
  exit;
}

if (!isset($_GET['id'])) {
  die("ID pembayaran tidak ditemukan!");
}

$id = $_GET['id'];

$query = mysqli_query($conn, "
    SELECT p.*, s.nama, s.nisn, s.alamat, pt.nama_petugas
    FROM pembayaran p
    JOIN siswa s ON p.id_siswa = s.id_siswa
    JOIN petugas pt ON p.id_petugas = pt.id_petugas
    WHERE p.id_pembayaran = '$id'
");

if (mysqli_num_rows($query) == 0) {
  die("Data pembayaran tidak ditemukan!");
}

$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bukti Pembayaran SPP</title>

  <!-- ✅ Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background-color: #e9f2ff;
      padding: 40px;
      font-family: "Poppins", sans-serif;
    }

    .bukti {
      max-width: 700px;
      margin: auto;
      background: #ffffff;
      padding: 40px;
      border-radius: 15px;
      box-shadow: 0 6px 15px rgba(13, 110, 253, 0.15);
      border-top: 6px solid #0d6efd;
    }

    h2 {
      color: #0d6efd;
      font-weight: bold;
      text-align: center;
      margin-bottom: 30px;
    }

    .table th {
      width: 40%;
      background-color: #f8f9fa;
    }

    @media print {
      .btn-print {
        display: none;
      }

      body {
        background: white;
        padding: 0;
      }

      .bukti {
        box-shadow: none;
        border: none;
      }
    }
  </style>
</head>

<body>

  <div class="bukti">
    <h2>🧾 Bukti Pembayaran SPP</h2>

    <table class="table table-bordered align-middle">
      <tr>
        <th>ID Pembayaran</th>
        <td><?= $data['id_pembayaran'] ?></td>
      </tr>
      <tr>
        <th>Nama Siswa</th>
        <td><?= $data['nama'] ?> (<?= $data['nisn'] ?>)</td>
      </tr>
      <tr>
        <th>Alamat</th>
        <td><?= $data['alamat'] ?></td>
      </tr>
      <tr>
        <th>Bulan / Tahun Dibayar</th>
        <td><?= $data['bulan_dibayar'] ?> / <?= $data['tahun_dibayar'] ?></td>
      </tr>
      <tr>
        <th>Tanggal Bayar</th>
        <td><?= date('d-m-Y', strtotime($data['tgl_bayar'])) ?></td>
      </tr>
      <tr>
        <th>Jumlah Bayar</th>
        <td>Rp <?= number_format($data['jumlah_bayar'], 0, ',', '.') ?></td>
      </tr>
      <tr>
        <th>Petugas</th>
        <td><?= $data['nama_petugas'] ?></td>
      </tr>
      <tr>
        <th>Status</th>
        <td>
          <span class="badge bg-success"><?= ucfirst($data['status']) ?></span>
        </td>
      </tr>
    </table>


    <div class="text-center mt-4">
      <button class="btn btn-primary btn-print" onclick="window.print()">
        🖨 Cetak
      </button>
      <a href="history_pembayaran.php" class="btn btn-secondary btn-print">
        ⬅ Kembali
      </a>
    </div>
  </div>

</body>

</html>