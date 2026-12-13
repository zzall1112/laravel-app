<?php
session_start();
include 'koneksi.php';

$id = $_GET['id'];

// AMBIL DATA
$data = mysqli_query($conn, "SELECT * FROM tamu WHERE id='$id'");
$d = mysqli_fetch_array($data);

// PROSES UPDATE
if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $ucapan = $_POST['ucapan'];
    $ket = $_POST['keterangan'];

    mysqli_query($conn, "UPDATE tamu SET 
        nama='$nama',
        alamat='$alamat',
        ucapan='$ucapan',
        keterangan='$ket'
    WHERE id='$id'");

    header("Location: tamu.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Tamu</title>
    <link rel="stylesheet" href="style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="profile">
         <img src="profile.jpeg" alt="">
    </div>
    <div class="menu">
        <a href="login.php" class="logout">Logout</a>
    </div>
</div>

<!-- MAIN -->
<div class="main">

    <div class="card form">
        <h2>UPDATE DATA TAMU</h2>

        <form method="POST">

            <label>Nama</label>
            <input type="text" name="nama" value="<?= $d['nama'] ?>" required>

            <label>Alamat</label>
            <input type="text" name="alamat" value="<?= $d['alamat'] ?>">

            <label>Ucapan</label>
            <input type="text" name="ucapan" value="<?= $d['ucapan'] ?>">

            <label>Keterangan</label>
            <select name="keterangan">
                <option <?= $d['keterangan']=='hadir'?'selected':'' ?>>hadir</option>
                <option <?= $d['keterangan']=='tidak hadir'?'selected':'' ?>>tidak hadir</option>
                <option <?= $d['keterangan']=='belum dikonfirmasi'?'selected':'' ?>>belum dikonfirmasi</option>
            </select>
            <div class="status-dot"></div>

            <br><br>

            <button type="submit" name="submit" class="btn-green">Konfirmasi</button>
            <a href="tamu.php" class="btn-red">Batal</a>

        </form>
    </div>

</div>

</body>
</html>