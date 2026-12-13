<?php
include "../../config/koneksi.php";

$tahun   = $_POST['tahun'];
$nominal = str_replace('.', '', $_POST['nominal']);

$query = "INSERT INTO spp (tahun, nominal) VALUES ('$tahun', '$nominal')";

if (mysqli_query($conn, $query)) {
  echo "<script>alert('Data SPP berhasil disimpan!'); window.location='index.php?page=data_spp';</script>";
} else {
  echo "<script>alert('Gagal menyimpan data SPP!'); window.location='index.php?page=data_spp';</script>";
}
?>
