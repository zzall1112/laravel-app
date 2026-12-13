<?php
include "../../config/koneksi.php";

$id_siswa = $_GET['id_siswa'];

// Ambil data SPP siswa
$query = mysqli_query($conn, "
    SELECT spp.id_spp, spp.tahun, spp.nominal
    FROM siswa
    JOIN spp ON siswa.id_spp = spp.id_spp
    WHERE siswa.id_siswa = '$id_siswa'
");

if (mysqli_num_rows($query) > 0) {
    $data = mysqli_fetch_assoc($query);
    $id_spp = $data['id_spp'];
    $tahun = $data['tahun'];
    $nominal_spp = $data['nominal'];

    // Hitung total pembayaran yang sudah dilakukan
    $query_bayar = mysqli_query($conn, "
        SELECT SUM(jumlah_bayar) AS total_bayar 
        FROM pembayaran 
        WHERE id_siswa = '$id_siswa' AND id_spp = '$id_spp'
    ");
    $bayar = mysqli_fetch_assoc($query_bayar);
    $total_bayar = $bayar['total_bayar'] ?? 0;

    // Hitung sisa tagihan
    $sisa = $nominal_spp - $total_bayar;
    if ($sisa < 0)
        $sisa = 0;

    // Daftar bulan default
    $semua_bulan = [
        'Januari',
        'Februari',
        'Maret',
        'April',
        'Mei',
        'Juni',
        'Juli',
        'Agustus',
        'September',
        'Oktober',
        'November',
        'Desember'
    ];

    // Ambil daftar bulan yang sudah dibayar di tahun tersebut
    $query_bulan = mysqli_query($conn, "
        SELECT bulan_dibayar 
        FROM pembayaran 
        WHERE id_siswa = '$id_siswa' AND id_spp = '$id_spp' AND tahun_dibayar = '$tahun'
    ");

    $bulan_sudah_bayar = [];
    while ($b = mysqli_fetch_assoc($query_bulan)) {
        $bulan_sudah_bayar[] = $b['bulan_dibayar'];
    }

    // Filter bulan yang belum dibayar
    $bulan_belum_bayar = array_values(array_diff($semua_bulan, $bulan_sudah_bayar));

    // Kirim data ke JavaScript
    echo json_encode([
        "success" => true,
        "tahun" => $tahun,
        "nominal" => $sisa,
        "bulan_tersisa" => $bulan_belum_bayar
    ]);
} else {
    echo json_encode(["success" => false]);
}
?>