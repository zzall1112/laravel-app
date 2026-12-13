<?php
$host = "sql101.infinityfree.com"; // Isikan MySQL Hostname kamu
$user = "if0_41782605";            // Isikan MySQL Username kamu
$pass = "U43YCt6LDAS1";         // Isikan Password akun InfinityFree
$db   = "if0_41782605_wedding_db";   // Isikan MySQL Database Name kamu

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}
?>
