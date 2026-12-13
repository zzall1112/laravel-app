<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include "koneksi.php";

$data = mysqli_query($koneksi,
    "SELECT nama, tanggal FROM absensi WHERE status='Sakit'"

);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Form Absen Izin</title>

<style>
body{
    margin:0;
    min-height:100vh;
    background:url('pict/rps.jpeg') center/cover;
    display:flex;
    justify-content:center;
    align-items:center;
    font-family:Arial;
}

.container{
    width:420px;
    background:rgba(0,150,200,.75);
    border-radius:20px;
    padding:20px;
    color:white;
}

h2{
    text-align:center;
    margin-bottom:15px;
}

table{
    width:100%;
    border-collapse:collapse;
    background:rgba(255,255,255,.2);
    border-radius:10px;
    overflow:hidden;
}

th,td{
    padding:10px;
    text-align:center;
}

thead{
    background:#fff;
    color:#333;
}

button{
    width:100%;
    margin-top:15px;
    padding:12px;
    border:none;
    border-radius:20px;
    background:linear-gradient(135deg,#ff4e50,#f00000);
    color:white;
    font-size:16px;
}
</style>
</head>

<body>
<div class="container">
    <h2>Form Absen Sakit</h2>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Siswa</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
        <?php $no=1; while($row=mysqli_fetch_assoc($data)){ ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $row['nama'] ?></td>
                <td><?= $row['tanggal'] ?></td>
            </tr>
        <?php } ?>
        </tbody>
    </table>

    <button onclick="history.back()">Kembali</button>
</div>
</body>
</html>
