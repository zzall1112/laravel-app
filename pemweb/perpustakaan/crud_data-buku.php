<?php

include 'koneksi.php';

if(isset($_POST['btnSimpan'])){
    $judul_buku = $_POST['judul_buku'];
    $nama_rak = $_POST['nama_rak'];
    $nama_kategori = $_POST['nama_kategori'];
    $penulis = $_POST['penulis'];
    $penerbit = $_POST['penerbit'];

    $simpan = mysqli_query($koneksi, "INSERT INTO data_buku (judul_buku, nama_rak, nama_kategori, penulis, penerbit)
    VALUES ('$judul_buku', '$nama_rak', '$nama_kategori', '$penulis', '$penerbit')");

    if($simpan){
    echo "<script>alert('Data Buku Berhasil Disimpan');
    document.location='data_buku.php'</script>";
} else {
    echo "<script>alert('Data Buku Gagal Disimpan');
    document.location='data_buku.php'</script>";
}

}

if(isset($_POST['btnUbah'])){
    $id_buku = $_POST['id_buku'];
    $judul_buku = $_POST['judul_buku'];
    $nama_rak = $_POST['nama_rak'];
    $nama_kategori = $_POST['nama_kategori'];
    $penulis = $_POST['penulis'];
    $penerbit = $_POST['penerbit'];

    $query = mysqli_query($koneksi, "UPDATE data_buku SET judul_buku = '$judul_buku', nama_rak = '$nama_rak', nama_kategori = '$nama_kategori', penulis = '$penulis', penerbit = '$penerbit' WHERE id_buku = '$id_buku'");

    if($query){
        echo "<script>alert('Data Buku berhasil diubah');
        document.location='data_buku.php';</script>";
    } else {
        echo "<script>alert('Data Buku gagal diubah');
        document.location='data_Buku.php';</script>";
    }

}
?>