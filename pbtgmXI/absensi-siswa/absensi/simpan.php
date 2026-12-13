<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include "koneksi.php";

if(isset($_POST['checkin'])){
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];
    $status = $_POST['status'];

    mysqli_query($koneksi, "INSERT INTO absensi (nama, kelas, status, tanggal) VALUES ('$nama','$kelas','$status',NOW())");
    header("Location: absen.php");
    exit;
}
?>
