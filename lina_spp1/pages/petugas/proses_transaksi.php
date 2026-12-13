<?php
session_start();
include "../../config/koneksi.php";

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'petugas') {
    header("Location: ../../index.php");
    exit;
}

$id_petugas = $_SESSION['id_petugas'];
$id_siswa = $_POST['id_siswa'];
$tgl_bayar = $_POST['tgl_bayar'];
$bulan_dibayar = $_POST['bulan_dibayar'];
$tahun_dibayar = $_POST['tahun_dibayar'];
$jumlah_bayar = $_POST['jumlah_bayar'];

// Ambil id_spp siswa
$q_spp = mysqli_query($conn, "SELECT id_spp FROM siswa WHERE id_siswa='$id_siswa'");
$d_spp = mysqli_fetch_assoc($q_spp);
$id_spp = $d_spp['id_spp'];

// Simpan ke tabel pembayaran
$query = "
    INSERT INTO pembayaran (id_petugas, id_siswa, tgl_bayar, bulan_dibayar, tahun_dibayar, id_spp, jumlah_bayar, status)
    VALUES ('$id_petugas', '$id_siswa', '$tgl_bayar', '$bulan_dibayar', '$tahun_dibayar', '$id_spp', '$jumlah_bayar', 'lunas')
";

if (mysqli_query($conn, $query)) {
    echo "<script>alert('Pembayaran berhasil disimpan!'); window.location='history_pembayaran.php';</script>";
} else {
    echo "<script>alert('Gagal menyimpan pembayaran!'); history.back();</script>";
}
?>