<?php
include "../../config/koneksi.php";

// Pastikan ada id_kelas di URL
if (!isset($_GET['id_kelas'])) {
    echo "<script>
        alert('ID kelas tidak ditemukan!');
        window.location='data_kelas.php';
    </script>";
    exit;
}

$id_kelas = $_GET['id_kelas'];

// Hapus data kelas dari database
$query = mysqli_query($conn, "DELETE FROM kelas WHERE id_kelas='$id_kelas'");

if ($query) {
    echo "<script>
        alert('Data kelas berhasil dihapus!');
        window.location='data_kelas.php';
    </script>";
} else {
    echo "<script>
        alert('Gagal menghapus data kelas!');
        window.location='data_kelas.php';
    </script>";
}
?>
