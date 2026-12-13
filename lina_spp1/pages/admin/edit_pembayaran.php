<?php
include "../../config/koneksi.php";

$id_pembayaran = $_POST['id_pembayaran'];
$id_petugas = $_POST['id_petugas'];
$id_siswa = $_POST['id_siswa'];
$id_spp = $_POST['id_spp'];
$tgl_bayar = $_POST['tgl_bayar'];
$bulan_dibayar = $_POST['bulan_dibayar'];
$tahun_dibayar = $_POST['tahun_dibayar'];
$jumlah_bayar = str_replace('.', '', $_POST['jumlah_bayar']);

$status = ($jumlah_bayar > 0) ? 'belum lunas' : 'lunas';

// Update data
$query = "
    UPDATE pembayaran SET 
        id_petugas='$id_petugas',
        id_siswa='$id_siswa',
        id_spp='$id_spp',
        tgl_bayar='$tgl_bayar',
        bulan_dibayar='$bulan_dibayar',
        tahun_dibayar='$tahun_dibayar',
        jumlah_bayar='$jumlah_bayar',
        status='$status'
    WHERE id_pembayaran='$id_pembayaran'
";

if (mysqli_query($conn, $query)) {
    echo "<script>alert('Data pembayaran berhasil diperbarui!'); window.location='index.php?page=data_pembayaran';</script>";
} else {
    echo "<script>alert('Gagal memperbarui data!'); window.location='index.php?page=data_pembayaran';</script>";
}
?>
