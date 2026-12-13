<?php
session_start(); // Pastikan session aktif
include "../../config/koneksi.php";

$id = $_GET['id_petugas'];

// Ambil username dari session login
$username_login = $_SESSION['username'];

// Ambil data petugas berdasarkan id yang akan dihapus
$query = mysqli_query($conn, "SELECT username FROM petugas WHERE id_petugas='$id'");
$data = mysqli_fetch_assoc($query);

// Cek apakah username yang akan dihapus sama dengan username yang sedang login
if ($data['username'] == $username_login) {
    echo "<script>
        alert('Gagal menghapus data! Anda tidak dapat menghapus akun yang sedang digunakan.');
        window.location='index.php?page=data_petugas';
    </script>";
} else {
    // Jika bukan akun sendiri, lanjutkan hapus
    $hapus = mysqli_query($conn, "DELETE FROM petugas WHERE id_petugas='$id'");
    if ($hapus) {
        echo "<script>
            alert('Data petugas berhasil dihapus!');
            window.location='index.php?page=data_petugas';
        </script>";
    } else {
        echo "<script>
            alert('Gagal menghapus data!');
            window.location='index.php?page=data_petugas';
        </script>";
    }
}
?>
