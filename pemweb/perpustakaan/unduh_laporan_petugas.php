<?php

include 'koneksi.php';

session_start();
if (!isset($_SESSION['login'])) {
  header("Location: login.php");
}
?>
<?php
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=LaporanPetugas.xls");
?>
<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8"/>
    <meta name="vimport" content="width=device-width,initial-scale=1.0"/>
    <title>Cetak Laporan</title>
    <style>
        thead th,
        thead td {
            vertical-align: middle !important;
            text-align: center;
            border: 1px solid #000000;
        }
        table,
        tbody th,
        tbody td {
            border: 1px solid;
            padding: 5px;
        }
        table {
            border-collapse: collapse;
        }
    </style>

  </head>
  <body>
    <h2 align="center">DATA PETUGAS</h2>
       <table>
  <thead>
    <tr>
      <th>No</th>
      <th>Nama Petugas</th>
      <th>Alamat</th>
      <th>Username</th>
      <th>Password</th>
      <th>Level</th>
      <th>Foto</th>
      <th>Aksi</th>
    </tr>
  </thead>

  <tbody>
    <?php
    $no = 1;
    $tampil = mysqli_query($koneksi, "SELECT * FROM petugas ORDER BY id DESC");
    while ($data = mysqli_fetch_assoc($tampil)) :
    ?>

      <tr>
        <td><?php echo $no++; ?></td>
        <td><?php echo $data['nama_petugas']; ?></td>
        <td><?php echo $data['alamat']; ?></td>
        <td><?php echo $data['username']; ?></td>
        <td><?php echo $data['password']; ?></td>
        <td><?php echo $data['level']; ?></td>
        <td>
          <a href="images/<?php echo $data['foto']; ?>">
            <img src="images/<?php echo $data['foto']; ?>" width="60" height="100" alt="">
          </a>
        </td>
    </tr>
    <?php endwhile; ?>
    </tbody>
</table>
  </body>
</html>