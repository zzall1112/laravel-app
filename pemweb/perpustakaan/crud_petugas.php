<?php
include 'koneksi.php';

if(isset($_POST['btnSimpan'])){
    $nama_petugas = $_POST['nama_petugas'];
    $alamat = $_POST['alamat'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $level = $_POST['level'];

    $ukuranfile = $_FILES['foto']['size'];
    $namaFile = $_FILES['foto']['name'];
    $tmpFile = $_FILES['foto']['tmp_name'];

    $dir = 'images/';
    $random = rand();

    if($ukuranfile < 1088779){
        move_uploaded_file($tmpFile, $dir . $random . '_' . $namaFile);
        $foto = $random . '_' . $namaFile;

        $simpan = mysqli_query($koneksi, "INSERT INTO petugas 
        (nama_petugas, alamat, username, password, level, foto)
        VALUES('$nama_petugas', '$alamat', '$username', '$password', '$level', '$foto')");

        echo "<script>alert('Data petugas berhasil disimpan');
        document.location='data_petugas.php';</script>";
    } else {
        echo "<script>alert('Ukuran foto terlalu besar');
        document.location='data_petugas.php';</script>";
    }
}

if(isset($_POST['btnUbah'])){
    $id = $_POST['id'];
    $nama_petugas = $_POST['nama_petugas'];
    $alamat = $_POST['alamat'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $level = $_POST['level'];

    $ukuranfile = $_FILES['foto']['size'];
    $namaFile = $_FILES['foto']['name'];
    $tmpFile = $_FILES['foto']['tmp_name'];
    $fotoLama = $_POST['fotoLama'];

    $dir = 'images/';
    $random = rand();

    if(empty($namaFile)){
        // tanpa upload foto baru
        $query = mysqli_query($koneksi, "UPDATE petugas SET 
            nama_petugas = '$nama_petugas',
            alamat = '$alamat',
            username = '$username',
            password = '$password',
            level = '$level',
            foto = '$fotoLama'
            WHERE id = '$id'");
    } else {
        // hapus foto lama
        $data = mysqli_query($koneksi, "SELECT * FROM petugas WHERE id = '$id'");
        $ambil = mysqli_fetch_assoc($data);

        if(file_exists('images/' . $ambil['foto'])){
            unlink('images/' . $ambil['foto']);
        }

        // upload foto baru
        move_uploaded_file($tmpFile, $dir . $random . '_' . $namaFile);
        $foto = $random . '_' . $namaFile;

        $query = mysqli_query($koneksi, "UPDATE petugas SET 
            nama_petugas = '$nama_petugas',
            alamat = '$alamat',
            username = '$username',
            password = '$password',
            level = '$level',
            foto = '$foto'
            WHERE id = '$id'");
    }

    if($query){
        echo "<script>alert('Data petugas berhasil diubah');
        document.location='data_petugas.php';</script>";
    } else {
        echo "<script>alert('Data petugas gagal diubah');
        document.location='data_petugas.php';</script>";
    }
}
?>