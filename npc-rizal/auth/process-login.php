<?php
session_start();

// Mengaktifkan pelacak error agar HTTP ERROR 500 tidak tampil kosong
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Menghubungkan ke database dengan jalur aman berbasis direktori server
require_once __DIR__ . '/../config/database.php';

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username' AND password = '$password'");

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        
        $_SESSION['login'] = true;
        $_SESSION['id'] = $row['id'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['nama_lengkap'] = $row['nama_lengkap'];
        $_SESSION['role'] = $row['role'];

        if ($row['role'] == 'admin') {
            header("Location: ../pages/admin/dashboard.php");
            exit;
        } else {
            header("Location: ../pages/user/dashboard.php");
            exit;
        }
    }
    
    header("Location: login.php?pesan=gagal");
    exit;
}
?>