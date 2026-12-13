<?php
include 'koneksi.php';

if (isset($_POST['simpan'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $ucapan = mysqli_real_escape_string($conn, $_POST['ucapan']);
    $keterangan = mysqli_real_escape_string($conn, $_POST['keterangan']);

    mysqli_query($conn, "INSERT INTO tamu (nama, alamat, ucapan, keterangan) 
    VALUES ('$nama', '$alamat', '$ucapan', '$keterangan')");

    header("Location: dashboard_tamu.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Input Data Kehadiran</title>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style2.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>

<div class="sidebar">
    <div class="profile">
        <img src="profile.jpeg" alt="">
    </div>

    <div class="menu">
        <a href="dashboard_tamu.php" class="active">Dashboard</a>
    </div>
</div>

<div class="main" style="display:flex; align-items:center; justify-content:center; min-height:90vh;">
    
    <div class="card-form">
        <h2>INPUT DATA KEHADIRAN</h2>

        <form action="" method="POST">

            <div class="input-group">
                <label>Nama</label>
                <input type="text" name="nama" required>
            </div>

            <div class="input-group">
                <label>Alamat</label>
                <input type="text" name="alamat" required>
            </div>

            <div class="input-group">
                <label>Ucapan</label>
                <input type="text" name="ucapan">
            </div>

            <div class="input-group">
                <label>Keterangan</label>
                <select name="keterangan" required>
                    <option value="">-- Pilih --</option>
                    <option value="hadir">Hadir</option>
                </select>
            </div>

            <div class="form-actions">
                <button type="submit" name="simpan" class="btn-green">Simpan</button>
                <a href="dashboard_tamu.php" class="btn-red">Batal</a>
            </div>

        </form>
    </div>

</div>

</body>
</html>