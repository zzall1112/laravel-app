<?php
session_start();
include "../../config/koneksi.php";

// Pastikan user sudah login
if (!isset($_SESSION['username'])) {
    echo "<script>
        alert('Anda harus login terlebih dahulu!');
        window.location='../../login.php';
    </script>";
    exit;
}

// Jika tombol simpan ditekan
if (isset($_POST['simpan'])) {

    // Ambil data dari form
    $id_petugas = $_POST['id_petugas'];
    $id_siswa = $_POST['id_siswa'];
    $tgl_bayar = $_POST['tgl_bayar'];
    $bulan_dibayar = $_POST['bulan_dibayar'];
    $tahun_dibayar = $_POST['tahun_dibayar'];

    // Bersihkan format angka
    $jumlah_bayar = str_replace('.', '', $_POST['jumlah_bayar']);

    // Ambil id_spp dari siswa
    $ambil_spp = mysqli_query($conn, "SELECT id_spp FROM siswa WHERE id_siswa='$id_siswa'");
    $data_spp = mysqli_fetch_assoc($ambil_spp);

    if (!$data_spp) {
        echo "<script>
            alert('Data SPP untuk siswa ini tidak ditemukan!');
            window.location='index.php?page=form_tambah_pembayaran';
        </script>";
        exit;
    }

    $id_spp = $data_spp['id_spp'];

    // 🔥 Ambil NOMINAL dari tabel spp sesuai id_spp & tahun
    $query_nominal = mysqli_query($conn, "
    SELECT nominal 
    FROM spp 
    WHERE id_spp='$id_spp' 
    AND tahun='$tahun_dibayar'
");

    // Ambil datanya
    $data_nominal = mysqli_fetch_assoc($query_nominal);

    // Validasi
    if (!$data_nominal) {
        die("Nominal SPP tidak sesuai dengan tahun!");
    }

    $nominal_spp = $data_nominal['nominal'];

    $status = ($jumlah_bayar >= $nominal_spp) ? 'lunas' : 'belum lunas';

    // Simpan ke database
    $query = "INSERT INTO pembayaran 
        (id_petugas, id_siswa, tgl_bayar, bulan_dibayar, tahun_dibayar, id_spp, jumlah_bayar, status)
        VALUES 
        ('$id_petugas', '$id_siswa', '$tgl_bayar', '$bulan_dibayar', '$tahun_dibayar', '$id_spp', '$jumlah_bayar', '$status')";

    $simpan = mysqli_query($conn, $query);

    if ($simpan) {
        echo "<script>
            alert('Data pembayaran berhasil disimpan!');
            window.location='index.php?page=data_pembayaran';
        </script>";
    } else {
        echo "<script>
            alert('Gagal menyimpan data pembayaran! " . mysqli_error($conn) . "');
            window.location='index.php?page=form_pembayaran';
        </script>";
    }
}
?>