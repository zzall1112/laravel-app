<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

// Menangkap id yang dikirim dari URL
$id = $_GET['id'];

// Menghapus data dari database
mysqli_query($conn, "DELETE FROM tamu WHERE id='$id'");

// Mengalihkan halaman kembali ke tamu.php (Kelola Data)
header("Location: tamu.php");
exit;
?>