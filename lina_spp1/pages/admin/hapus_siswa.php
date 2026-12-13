<?php
session_start(); // Pastikan session aktif
include "../../config/koneksi.php";

$nisn = $_GET['nisn'];

// Ambil username dari session login
$username_login = $_SESSION['username'];

// Ambil data siswa berdasarkan NISN yang akan dihapus
$query = mysqli_query($conn, "SELECT username FROM siswa WHERE nisn='$nisn'");
$data = mysqli_fetch_assoc($query);

// Cek apakah username yang akan dihapus sama dengan username yang sedang login
if ($data['username'] == $username_login) {
    echo "<script>
        alert('Gagal menghapus data! Anda tidak dapat menghapus akun yang sedang digunakan.');
        window.location='index.php?page=data_siswa';
    </script>";
} else {
    // Jika bukan akun sendiri, lanjutkan hapus
    $hapus = mysqli_query($conn, "DELETE FROM siswa WHERE nisn='$nisn'");
    if ($hapus) {
        echo "<script>
            alert('Data siswa berhasil dihapus!');
            window.location='index.php?page=data_siswa';
        </script>";
    } else {
        echo "<script>
            alert('Gagal menghapus data!');
            window.location='index.php?page=data_siswa';
        </script>";
    }
}
?>
