<?php
session_start();
include 'koneksi.php';

$username = trim($_POST['username']);
$password = trim($_POST['password']);

$query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
$user = mysqli_fetch_assoc($query);

if ($user) {
    if ($password == $user['password']) {

        $_SESSION['login'] = true;
        $_SESSION['id_user'] = $user['id'];
        $_SESSION['nama'] = $user['nama'];

        header("Location: dashboard.php");
        exit;

    } else {
        echo "Password salah";
    }
} else {
    echo "Username tidak ditemukan";
}
?>