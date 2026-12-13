<?php

include 'koneksi.php';



$id_buku=$_GET['id_buku'];

$hapus = mysqli_query($koneksi, "DELETE FROM data_buku
WHERE id_buku = '$id_buku'");
if ($hapus) {

echo "<script>alert('Data Buku berhasil dihapus'); 
document.location='data_buku.php';</script>";


}else {
echo "<script>alert('Data Buku gagal dihapus');
document.location='data_buku.php';</script>";
}
?>