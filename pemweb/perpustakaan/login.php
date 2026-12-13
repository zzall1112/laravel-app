<?php
include "koneksi.php";
session_start();

if (isset($_SESSION['login'])) {
    header("Location: data_petugas.php");
    exit;
}

if (isset($_POST['btnLogin'])) {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $data = mysqli_query($koneksi, "SELECT * FROM petugas WHERE username='$username'");

    if (mysqli_num_rows($data) == 1) {

        $baris = mysqli_fetch_assoc($data);

        if ($password == $baris['password']) {

            $_SESSION['id'] = $baris['id'];
            $_SESSION['nama_petugas'] = $baris['nama_petugas'];
            $_SESSION['login'] = true;

            header("Location: data_petugas.php");
            exit;

        } else {
            echo "<script>alert('Username atau Password salah!')</script>";
        }

    } else {
        echo "<script>alert('Username atau Password salah!')</script>";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Penjualan Sederhana</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    
    <div class="container">
        <h2 align="center">LOGIN</h2>
        <form action="" method="post">
            <div class="row">
                <div class="col-75">
                    <input type="text" name="username" placeholder="username" required>
                </div>
            </div>

             <div class="row">
                <div class="col-75">
                    <input type="password" name="password" placeholder="password" required>
                </div>
            </div>

            <br>
            <div class="row">
                <div class="col-75">
                    <input type="submit" value="LOGIN" name="btnLogin">
                     <input type="reset" value="CANCEL">
                </div>
            </div>
        </form>
    </div>
</body>
</html>