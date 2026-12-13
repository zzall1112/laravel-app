<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';
// Ambil data dari tabel tamu untuk ditampilkan di laporan
$data = mysqli_query($conn, "SELECT * FROM tamu ORDER BY id DESC");
$no_urut = 1; 
?>

<!DOCTYPE html>
<html>
<head>
    <title>Laporan Kehadiran</title>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>
    <div class="sidebar">
        <div class="profile">
             <img src="profile.jpeg" alt="">
        </div>

        <div class="menu">
            <a href="dashboard.php">Dashboard</a>
            <a href="tamu.php">Kelola Data</a>
            <a href="laporan.php">Laporan</a>
            <a href="login.php" class="logout">Logout</a>
        </div>
    </div>

    <div class="main">
        
        <div class="header" style="width: 100%; text-align: left; box-sizing: border-box; margin-bottom: 20px;">
            Laporan
        </div>

        <div style="background: #ffffff; padding: 10px 25px; border-radius: 20px; font-weight: 700; width: fit-content; margin-bottom: 20px; box-shadow: 0 4px 6px rgba(0,0,0,0.02);">
            Data Kehadiran
        </div>

        <div class="card" style="width: 100%; box-sizing: border-box; overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>NO</th>
                        <th>Nama</th>
                        <th>Alamat</th>
                        <th>Ucapan</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($d = mysqli_fetch_array($data)) { ?>
                    <tr>
                        <td><?= $no_urut++ ?></td>
                        <td><?= $d['nama'] ?></td>
                        <td><?= $d['alamat'] ?></td>
                        <td><?= $d['ucapan'] ?></td>
                        <td><?= $d['keterangan'] ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

    </div>
</body>
</html>