<?php
include "../../config/koneksi.php";

$id_spp = $_GET['id_spp'];
$query = "DELETE FROM spp WHERE id_spp='$id_spp'";

if (mysqli_query($conn, $query)) {
  echo "<script>alert('Data SPP berhasil dihapus!'); window.location='index.php?page=data_spp';</script>";
} else {
  echo "<script>alert('Gagal menghapus data SPP!'); window.location='index.php?page=data_spp';</script>";
}
?>
