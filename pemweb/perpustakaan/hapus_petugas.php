<?php
include 'koneksi.php';

$id = $_GET['id'];
    $query = mysqli_query($koneksi,"SELECT * FROM petugas WHERE id ='$id'");
    $ambil = mysqli_fetch_assoc($query);
    unlink('images/' .$ambil['foto']);
    $hapus = mysqli_query($koneksi, "DELETE FROM petugas WHERE id = '$id'");
    if ($hapus) {
        echo "<script>alert('Data petugas berhasil dihapus');
        document.location='data_petugas.php';</script>";
    } else {
        echo "<script>alert('Data petugas gagal dihapus');
        document.location='data_petugas.php';</script>";
    }
?>