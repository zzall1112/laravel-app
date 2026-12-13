<?php
session_start();
include 'koneksi.php';

if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $ucapan = $_POST['ucapan'];

    // Query INSERT tanpa no_telp
    mysqli_query($conn, "INSERT INTO tamu (nama, alamat, ucapan, keterangan) VALUES ('$nama', '$alamat', '$ucapan', 'belum dikonfirmasi')");

    header("Location: tamu.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Tamu</title>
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

    <div class="card form">
        <h2>INPUT DATA TAMU</h2>

        <form method="POST">
            <label>Nama</label>
            <input type="text" name="nama" required>

            <label>Alamat</label>
            <input type="text" name="alamat" required>

            <label>Ucapan</label>
            <input type="text" name="ucapan">

            <label>Keterangan</label>
            <input type="text" value="belum dikonfirmasi" readonly style="background: #eee;">
            
            <div style="text-align: center; margin-top: 20px;">
                <button type="submit" name="submit" class="btn btn-green" style="padding: 10px 30px;">Konfirmasi</button>
                <a href="tamu.php" class="btn btn-red" style="padding: 10px 30px; text-decoration:none;">Batal</a>
            </div>
        </form>
    </div>

</div>

</body>
</html>