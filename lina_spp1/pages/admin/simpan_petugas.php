<?php
include "../../config/koneksi.php";

if (isset($_POST['simpan'])) {
    $nama = $_POST['nama_petugas'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $level = $_POST['level'];

    $query = mysqli_query($conn, "INSERT INTO petugas (nama_petugas, username, password, level)
                                  VALUES ('$nama', '$username', '$password', '$level')");

    if ($query) {
     echo "<script>alert('Data petugas berhasil ditambahkan!'); window.location='index.php?page=data_petugas';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan data!');</script>";
    }
}
?>


