<?php
include "../../config/koneksi.php";

$id_spp   = $_POST['id_spp'];
$tahun    = $_POST['tahun'];
$nominal  = str_replace('.', '', $_POST['nominal']); // hilangkan titik jika format uang

$query = "
    UPDATE spp SET 
        tahun = '$tahun',
        nominal = '$nominal'
    WHERE id_spp = '$id_spp'
";

$update = mysqli_query($conn, $query);

if ($update) {
    echo "<script>alert('Data SPP berhasil diperbarui!'); window.location='index.php?page=data_spp';</script>";
} else {
    echo "<script>alert('Gagal memperbarui data SPP!'); window.location='index.php?page=data_spp';</script>";
}
?>
