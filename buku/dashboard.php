<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

$total = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tamu"));
$hadir = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tamu WHERE keterangan='hadir'"));
$tidak = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tamu WHERE keterangan='tidak hadir'"));
$belum = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tamu WHERE keterangan='belum dikonfirmasi'"));
?>

<!DOCTYPE html>
<html>

<head>
    <title>Dashboard</title>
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

        <div class="header" style="width: 100%; max-width: 2000px; margin: 0 auto 30px auto;">
            Dashboard
        </div>

        <div class="cards" style="width: 100%; max-width: 800px; margin: 0 auto 30px auto;">
            <div class="card-small">
                <div class="box blue"></div>
                <div>
                    Total<br>
                    <?= $total ?>
                </div>
            </div>

            <div class="card-small">
                <div class="box green"></div>
                <div>
                    Hadir<br>
                    <?= $hadir ?>
                </div>
            </div>

            <div class="card-small">
                <div class="box red"></div>
                <div>
                    Tidak Hadir<br>
                    <?= $tidak ?>
                </div>
            </div>
        </div>

        <div class="card" style="width: 100%; max-width: 1500px; height: 350px; margin: 0 auto; background: #ffffff;">
            </div>

    </div>

</body>
</html>