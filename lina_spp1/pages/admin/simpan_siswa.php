<?php
include "../../config/koneksi.php";

if (isset($_POST['simpan'])) {
    $nisn = $_POST['nisn'];
    $nis = $_POST['nis'];
    $nama = $_POST['nama'];
    $id_kelas = $_POST['id_kelas'];
    $alamat = $_POST['alamat'];
    $no_telp = $_POST['no_telp'];
    $id_spp = $_POST['id_spp'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($conn, "INSERT INTO siswa (nisn, nis, nama, id_kelas, alamat, no_telp, id_spp, username, password)
                  VALUES ('$nisn', '$nis', '$nama', '$id_kelas', '$alamat', '$no_telp', '$id_spp', '$username', '$password')");

    if ($query) {
        echo "<script>alert('Data siswa berhasil ditambahkan!'); window.location='index.php?page=data_siswa';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan data siswa!');</script>";
    }
}
?>