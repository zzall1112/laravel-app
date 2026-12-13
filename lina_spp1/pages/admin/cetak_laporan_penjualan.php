<?php
include 'config/koneksi.php';
session_start();
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE-edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cetak Laporan Pembayaran</title>
  <style>
    body {
      font-family: Arial, sans-serif;
    }

    h2 {
      text-align: center;
      margin-bottom: 20px;
    }

    thead th {
      background-color: #f2f2f2;
      text-align: center;
      border: 1px solid #000;
      padding: 6px;
    }

    tbody td {
      border: 1px solid #000;
      padding: 6px;
    }

    table {
      border-collapse: collapse;
      width: 100%;
      margin-top: 10px;
    }

    .center {
      text-align: center;
    }
  </style>
</head>

<body>
  <h2>
    <img src="asset/gambar/ifsu.jpg" width="50" height="50" style="vertical-align: middle;">
    <br>
    LAPORAN TRANSAKSI PEMBAYARAN SPP
  </h2>

  <table border="1" cellpadding="8" cellspacing="0">
    <thead>
      <tr>
        <th>No</th>
        <th>Nama Siswa</th>
        <th>Petugas</th>
        <th>Tanggal Bayar</th>
        <th>Bulan Dibayar</th>
        <th>Tahun Dibayar</th>
        <th>Nominal SPP (Rp)</th>
        <th>Jumlah Bayar (Rp)</th>
        <th>Sisa Pembayaran (Rp)</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $no = 1;
      // Sesuaikan dengan nama tabel kamu
      $query = mysqli_query($koneksi, "
        SELECT 
          pembayaran.*, 
          siswa.nama AS nama_siswa, 
          petugas.nama_petugas, 
          spp.nominal 
        FROM pembayaran
        INNER JOIN siswa ON pembayaran.nisn = siswa.nisn
        INNER JOIN petugas ON pembayaran.id_petugas = petugas.id_petugas
        INNER JOIN spp ON pembayaran.id_spp = spp.id_spp
        ORDER BY pembayaran.id_pembayaran DESC
      ");

      while ($data = mysqli_fetch_assoc($query)):
        $sisa = $data['nominal'] - $data['jumlah_bayar'];
        $status = ($sisa <= 0) ? 'Lunas' : 'Belum Lunas';
        ?>
        <tr>
          <td class="center"><?= $no++; ?></td>
          <td><?= $data['nama_siswa']; ?></td>
          <td><?= $data['nama_petugas']; ?></td>
          <td class="center"><?= $data['tgl_bayar']; ?></td>
          <td class="center"><?= $data['bulan_dibayar']; ?></td>
          <td class="center"><?= $data['tahun_dibayar']; ?></td>
          <td class="center"><?= number_format($data['nominal'], 0, ',', '.'); ?></td>
          <td class="center"><?= number_format($data['jumlah_bayar'], 0, ',', '.'); ?></td>
          <td class="center"><?= number_format($sisa, 0, ',', '.'); ?></td>
          <td class="center"><?= $status; ?></td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>

  <script>
    window.print();
  </script>
</body>

</html>