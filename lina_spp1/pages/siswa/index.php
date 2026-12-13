<?php
session_start();
include "../../config/koneksi.php";

if (!isset($_SESSION['nisn'])) {
    header("Location: ../../login.php");
    exit;
}

$nisn = $_SESSION['nisn'];

$query_siswa = mysqli_query($conn, "SELECT * FROM siswa WHERE nisn = '$nisn'");
$siswa = mysqli_fetch_assoc($query_siswa);

$query_pembayaran = mysqli_query($conn, "
    SELECT 
        pembayaran.id_pembayaran,
        pembayaran.tgl_bayar,
        pembayaran.bulan_dibayar,
        pembayaran.tahun_dibayar,
        pembayaran.jumlah_bayar,
        petugas.nama_petugas,
        spp.nominal,
        pembayaran.status
    FROM pembayaran
    JOIN petugas ON pembayaran.id_petugas = petugas.id_petugas
    JOIN spp ON pembayaran.id_spp = spp.id_spp
    JOIN siswa ON pembayaran.id_siswa = siswa.id_siswa
    WHERE siswa.nisn = '$nisn'
    ORDER BY pembayaran.tgl_bayar DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Pembayaran</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-green-100 via-green-50 to-yellow-100 font-sans">

<div class="flex min-h-screen">

    <!-- Sidebar -->
    <aside class="w-64 bg-gradient-to-b from-green-600 to-green-400 text-white flex flex-col justify-between shadow-xl">
        
        <div>
            <div class="p-6 text-center border-b border-white/30">
                <h2 class="text-xl font-bold">Dashboard Siswa</h2>
            </div>

            <nav class="p-4">
                <a href="index.php" class="flex items-center gap-2 bg-white text-green-600 px-4 py-2 rounded-xl font-semibold shadow hover:bg-gray-100 transition">
                    💰 Riwayat Pembayaran
                </a>
            </nav>
        </div>

        <div class="p-4 border-t border-white/30">
            <a href="../../logout.php" class="block bg-red-500 hover:bg-red-600 text-center py-2 rounded-xl font-semibold transition">
                🚪 Logout
            </a>
        </div>
    </aside>

    <!-- Main -->
    <main class="flex-1">

        <!-- Navbar -->
        <div class="bg-white/80 backdrop-blur shadow px-6 py-4 flex justify-between items-center">
            <h1 class="text-lg font-semibold text-green-700">Riwayat Pembayaran</h1>
            <span class="text-sm text-gray-600">
                Siswa: <?= htmlspecialchars($siswa['nama']); ?>
            </span>
        </div>

        <!-- Content -->
        <div class="p-6">

            <div class="bg-white/80 backdrop-blur rounded-2xl shadow-xl overflow-hidden">

                <!-- Header -->
                <div class="bg-gradient-to-r from-green-600 to-green-400 text-white px-6 py-3 text-lg font-semibold">
                    Daftar Pembayaran SPP
                </div>

                <!-- Table -->
                <table class="min-w-full text-sm text-center rounded-lg overflow-hidden">
    
    <!-- HEADER -->
    <thead class="bg-gray-200 text-gray-700">
        <tr>
            <th class="py-3 px-3">No</th>
            <th class="py-3 px-3">Tanggal Bayar</th>
            <th class="py-3 px-3">Bulan</th>
            <th class="py-3 px-3">Tahun</th>
            <th class="py-3 px-3 text-right">Jumlah Bayar</th>
            <th class="py-3 px-3">Status</th>
        </tr>
    </thead>

    <!-- BODY -->
    <tbody class="text-gray-700">
        <?php
        $no = 1;
        if (mysqli_num_rows($query_pembayaran) > 0) {
            while ($row = mysqli_fetch_assoc($query_pembayaran)) {

                $isLunas = strtolower($row['status']) == 'lunas';

                echo "
                <tr class='bg-gray-100 border-b hover:bg-gray-200 transition'>
                    <td class='py-2 px-3'>{$no}</td>
                    <td class='py-2 px-3'>" . date('d M Y', strtotime($row['tgl_bayar'])) . "</td>
                    <td class='py-2 px-3'>{$row['bulan_dibayar']}</td>
                    <td class='py-2 px-3'>{$row['tahun_dibayar']}</td>
                    <td class='py-2 px-3 text-right'>Rp " . number_format($row['jumlah_bayar'], 0, ',', '.') . "</td>
                    <td class='py-2 px-3'>
                        <span class='px-3 py-1 rounded-full text-xs font-semibold " . 
                        ($isLunas ? "bg-green-500 text-white" : "bg-red-500 text-white") . "'>
                            " . ($isLunas ? "Lunas" : "Belum lunas") . "
                        </span>
                    </td>
                </tr>";
                $no++;
            }
        } else {
            echo "
            <tr>
                <td colspan='6' class='py-4 text-gray-500 italic'>
                    Belum ada riwayat pembayaran
                </td>
            </tr>";
        }
        ?>
    </tbody>

</table>

            </div>

        </div>

    </main>

</div>

</body>
</html>