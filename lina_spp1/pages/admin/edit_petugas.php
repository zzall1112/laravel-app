<?php
include "../../config/koneksi.php";

if (isset($_POST['update'])) {
    $id_petugas = $_POST['id_petugas'];
    $nama = $_POST['nama_petugas'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $level = $_POST['level'];

    // Jika password dikosongkan, jangan ubah password
    if (empty($password)) {
        $query = mysqli_query($conn, "UPDATE petugas 
                                      SET nama_petugas='$nama', username='$username', level='$level'
                                      WHERE id_petugas='$id_petugas'");
    } else {
        $query = mysqli_query($conn, "UPDATE petugas 
                                      SET nama_petugas='$nama', username='$username', password='$password', level='$level'
                                      WHERE id_petugas='$id_petugas'");
    }

    if ($query) {
        echo "<script>
            alert('Data petugas berhasil diperbarui!');
            window.location='index.php?page=data_petugas';
        </script>";
    } else {
        echo "<script>
            alert('Gagal memperbarui data!');
            window.location='index.php?page=data_petugas';
        </script>";
    }
}
?>
