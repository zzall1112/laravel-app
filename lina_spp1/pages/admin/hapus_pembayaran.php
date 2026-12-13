<?php
include "../../config/koneksi.php";

// Pastikan parameter id_pembayaran ada
if (!isset($_GET['id_pembayaran'])) {
    echo "<script>
        alert('ID pembayaran tidak ditemukan!');
        window.location.href='index.php?page=data_pembayaran';
    </script>";
    exit;
}

$id_pembayaran = mysqli_real_escape_string($conn, $_GET['id_pembayaran']);

// Cek apakah data pembayaran ada
$cek = mysqli_query($conn, "SELECT * FROM pembayaran WHERE id_pembayaran = '$id_pembayaran'");
if (mysqli_num_rows($cek) === 0) {
    echo "<script>
        alert('Data pembayaran tidak ditemukan atau sudah dihapus!');
        window.location.href='index.php?page=data_pembayaran';
    </script>";
    exit;
}

// Hapus data pembayaran
$hapus = mysqli_query($conn, "DELETE FROM pembayaran WHERE id_pembayaran = '$id_pembayaran'");

if ($hapus) {
    echo "<script>
        alert('Data pembayaran berhasil dihapus!');
        window.location.href='index.php?page=data_pembayaran';
    </script>";
} else {
    echo "<script>
        alert('Gagal menghapus data pembayaran!');
        window.location.href='index.php?page=data_pembayaran';
    </script>";
}
?>
