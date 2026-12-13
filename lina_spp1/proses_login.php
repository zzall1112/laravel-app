<?php
session_start();
include "config/koneksi.php";

$username = $_POST['username'];
$password = $_POST['password'];

$query_petugas = mysqli_query($conn, "SELECT * FROM petugas WHERE username='$username' AND password='$password'");
$data_petugas = mysqli_fetch_assoc($query_petugas);
$query_siswa = mysqli_query($conn, "SELECT * FROM siswa WHERE username='$username' AND password='$password'");

$data_siswa = mysqli_fetch_assoc($query_siswa);
if ($data_petugas) {

    $_SESSION['username'] = $data_petugas['username'];
    $_SESSION['nama_petugas'] = $data_petugas['nama_petugas'];
    $_SESSION['level'] = $data_petugas['level'];
    $_SESSION['id_petugas'] = $data_petugas['id_petugas'];

    if ($data_petugas['level'] == 'administrator') {
        header("Location: pages/admin/index.php");
    } else {
        header("Location: pages/petugas/index.php");
    }
} elseif ($data_siswa) {
    $_SESSION['username'] = $data_siswa['username'];
    $_SESSION['nama'] = $data_siswa['nama'];
    $_SESSION['nisn'] = $data_siswa['nisn'];
    $_SESSION['level'] = 'siswa';
    header("Location: pages/siswa/index.php");
} else {
    echo "<script>alert('Username atau password salah!'); 
window.location='index.php';</script>";
}
?>