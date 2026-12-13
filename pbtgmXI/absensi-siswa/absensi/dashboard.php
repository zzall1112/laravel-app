<?php
include 'koneksi.php';
$tanggal_hari_ini = date('Y-m-d');

/* Total siswa */
$qTotal = mysqli_query($koneksi, "SELECT COUNT(DISTINCT nama) AS total FROM absensi");
$total = mysqli_fetch_assoc($qTotal)['total'];

/* Hadir hari ini */
$qHadir = mysqli_query(
  $koneksi,
  "SELECT COUNT(*) AS hadir FROM absensi 
 WHERE status='Hadir' AND DATE(tanggal)='$tanggal_hari_ini'"
);
$hadir = mysqli_fetch_assoc($qHadir)['hadir'];

/* Tidak hadir hari ini */
$qTidak = mysqli_query(
  $koneksi,
  "SELECT COUNT(*) AS tidak FROM absensi 
 WHERE status!='Hadir' AND DATE(tanggal)='$tanggal_hari_ini'"
);
$tidak = mysqli_fetch_assoc($qTidak)['tidak'];
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Absensi</title>

  <style>
    * {
      box-sizing: border-box
    }

    body {
      font-family: Arial, sans-serif;
      margin: 0;
      background:
        linear-gradient(rgba(223, 241, 255, .45), rgba(223, 241, 255, .45)),
        url("pict/rps.jpeg") no-repeat center fixed;
      background-size: cover;
    }

    .container {
      width: 95%;
      margin: auto
    }

    /* ================= HEADER ================= */
    .header {
      background: rgba(255, 255, 255, .7);
      padding: 15px 20px;
      border-radius: 15px;
      margin: 20px 0;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .header-left {
      display: flex;
      align-items: center;
      gap: 15px;
    }

    .logo {
      width: 55px;
      height: 55px;
      object-fit: contain;
    }

    .logout {
      background: #4bb7ff;
      padding: 8px 16px;
      border-radius: 10px;
      color: #fff;
      text-decoration: none;
      font-weight: bold;
    }

    /* ================= CARDS ================= */
    .cards {
      display: flex;
      gap: 20px;
      overflow-x: auto;
      padding-bottom: 10px;
    }

    .card {
      min-width: 220px;
      padding: 20px;
      border-radius: 15px;
      text-align: center;
      font-size: 16px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, .15);
      backdrop-filter: blur(5px);
    }

    .card h2 {
      margin: 10px 0 0;
      font-size: 28px;
    }

    .blue {
      background: #4bb7ff
    }

    .yellow {
      background: #ffe45c
    }

    .red {
      background: #c97a7a
    }

    /* scrollbar cards */
    .cards::-webkit-scrollbar {
      height: 6px
    }

    .cards::-webkit-scrollbar-thumb {
      background: #aaa;
      border-radius: 10px;
    }

    /* ================= TABLE ================= */
    .table-box {
      margin-top: 20px;
      background: rgba(255, 255, 255, .7);
      padding: 20px;
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, .15);
      overflow-x: auto;
    }

    table {
      width: 100%;
      min-width: 600px;
      border-collapse: collapse;
    }

    th,
    td {
      padding: 12px;
      border-bottom: 1px solid #ddd;
    }

    th {
      background: #6ab04c;
      color: #fff;
    }

    tr:hover {
      background: #f1f9ff
    }

    /* ================= MOBILE ================= */
    @media(max-width:768px) {
      .header h2 {
        font-size: 18px
      }

      .logout {
        padding: 6px 12px;
        font-size: 14px
      }

      .card {
        min-width: 200px
      }

      .card h2 {
        font-size: 24px
      }
    }

    .card img {
      width: 45px;
      margin-bottom: 10px;
    }
  </style>
</head>

<body>
  <div class="container">

    <!-- HEADER -->
    <div class="header">
      <div class="header-left">
        <img src="pict/logo.png" class="logo">
        <div>
          <h2>Admin Dashboard</h2>
          <small>Absensi Siswa</small>
        </div>
      </div>
      <a href="logout-admin.php" class="logout">Logout</a>
    </div>

    <div class="header">
      <div class="cards">

        <div class="card blue">
          <img src="pict/user.png">
          <div>Total Siswa</div>
          <h2><?= $total ?></h2>
        </div>

        <div class="card yellow">
          <img src="pict/cek.png">
          <div>Siswa Hadir hari ini</div>
          <h2><?= $hadir ?></h2>
        </div>

        <div class="card red">
          <img src="pict/silang.png">
          <div>Siswa yang tidak hadir hari ini</div>
          <h2><?= $tidak ?></h2>
        </div>

      </div>


    </div>
  </div>

  </div>

  <!-- TABLE -->
  <div class="table-box">
    <h3>Absensi Terbaru</h3>
    <table>
      <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Kelas</th>
        <th>Status</th>
        <th>Tanggal</th>
      </tr>
      <?php
      $no = 1;
      $data = mysqli_query($koneksi, "SELECT * FROM absensi ORDER BY tanggal DESC LIMIT 10");
      while ($d = mysqli_fetch_assoc($data)) {
        ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><?= $d['nama'] ?></td>
          <td><?= $d['kelas'] ?></td>
          <td><?= $d['status'] ?></td>
          <td><?= $d['tanggal'] ?></td>
        </tr>
      <?php } ?>
    </table>
  </div>

  </div>
</body>

</html>