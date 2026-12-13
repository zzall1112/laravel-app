<?php
include "../../config/koneksi.php";

$nisn = $_POST['nisn'];
$nis = $_POST['nis'];
$nama = $_POST['nama'];
$id_kelas = $_POST['id_kelas'];
$alamat = $_POST['alamat'];
$no_telp = $_POST['no_telp'];
$id_spp = $_POST['id_spp'];
$username = $_POST['username'];
$password = $_POST['password'];

if (!empty($password)) {
    $query = "UPDATE siswa SET 
                nis='$nis',
                nama='$nama',
                id_kelas='$id_kelas',
                alamat='$alamat',
                no_telp='$no_telp',
                id_spp='$id_spp',
                username='$username',
                password='$password'
              WHERE nisn='$nisn'";
} else {
    $query = "UPDATE siswa SET 
                nis='$nis',
                nama='$nama',
                id_kelas='$id_kelas',
                alamat='$alamat',
                no_telp='$no_telp',
                id_spp='$id_spp',
                username='$username'
              WHERE nisn='$nisn'";
}

$update = mysqli_query($conn, $query);

if ($update) {
    echo "<script>alert('Data siswa berhasil diperbarui!'); window.location='index.php?page=data_siswa';</script>";
} else {
    echo "<script>alert('Gagal memperbarui data siswa!');</script>";
}
?>
