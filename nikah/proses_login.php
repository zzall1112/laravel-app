<?php
session_start();
include 'koneksi.php';

// Lindungi dari SQL Injection dengan mysqli_real_escape_string
$username = mysqli_real_escape_string($conn, trim($_POST['username']));
$password = trim($_POST['password']);

$query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
$user = mysqli_fetch_assoc($query);

if ($user) {
    // Cek password (plaintext sesuai isi database kamu)
    if ($password == $user['password']) {

        $_SESSION['login'] = true;
        $_SESSION['id_user'] = $user['id'];
        
        // SESUAIKAN: Di tabel kamu kolomnya 'nama_petugas'
        $_SESSION['nama'] = $user['nama_petugas'];

        // Pastikan nama file dashboard-nya benar (dashboard.php atau dashboard_admin.php?)
        header("Location: dashboard.php");
        exit;

    } else {
        echo "<script>alert('Password salah!'); window.history.back();</script>";
    }
} else {
    echo "<script>alert('Username tidak ditemukan!'); window.history.back();</script>";
}
?>
