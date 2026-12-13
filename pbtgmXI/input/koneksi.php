
<?php
// koneksi.php
// Digunakan untuk menyambungkan PHP ke database MySQL
$host = "localhost"; // server MySQL
$user = "root"; // username default di Laragon
$pass = ""; // password kosong
$db = "db_siswa"; // nama database
// Membuat koneksi
$koneksi = mysqli_connect($host, $user, $pass, $db) or die
(mysqli_error($koneksi));
?>

