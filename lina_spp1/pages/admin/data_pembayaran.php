<?php
include "../../config/koneksi.php";

// Ambil data semua pembayaran dengan urutan sesuai ID
$query = "
SELECT 
    p.id_pembayaran,
    p.id_siswa,
    p.id_spp,
    p.tgl_bayar,
    p.bulan_dibayar,
    p.tahun_dibayar,
    p.jumlah_bayar,
    p.status,
    s.nama AS nama_siswa,
    pt.nama_petugas,
    spp.nominal
FROM pembayaran p
LEFT JOIN siswa s ON p.id_siswa = s.id_siswa
LEFT JOIN petugas pt ON p.id_petugas = pt.id_petugas
LEFT JOIN spp ON p.id_spp = spp.id_spp
ORDER BY s.id_siswa, p.id_spp, p.id_pembayaran ASC
";

$result = mysqli_query($conn, $query);

// Array untuk menyimpan sisa tiap siswa
$sisaSpp = [];
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pembayaran - Sistem Pembayaran SPP</title>
    <style>
        a.tambah {
            display: inline-block;
            background-color: #43a047;
            color: white;
            padding: 10px 15px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: background 0.3s ease;
        }

        a.tambah:hover {
            background-color: #2e7d32;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            margin-top: 20px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
        }

        th,
        td {
            padding: 12px 15px;
            text-align: center;
            font-size: 14px;
        }

        th {
            background: linear-gradient(135deg, #66bb6a, #fdd835);
            color: #1b5e20;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }

        tr:nth-child(even) {
            background-color: #f9fbe7;
        }

        tr:hover {
            background-color: #e8f5e9;
        }

        td a {
            text-decoration: none;
            font-weight: 500;
            color: #2e7d32;
            transition: color 0.3s;
        }

        td a:hover {
            color: #f9a825;
        }

        td[colspan] {
            color: #777;
            font-style: italic;
            text-align: center;
        }

        @media (max-width: 900px) {

            table,
            thead,
            tbody,
            th,
            td,
            tr {
                display: block;
            }

            thead tr {
                display: none;
            }

            tr {
                margin-bottom: 15px;
                background: white;
                border-radius: 10px;
                box-shadow: 0 1px 5px rgba(0, 0, 0, 0.1);
                overflow: hidden;
                padding: 10px;
            }

            td {
                display: flex;
                justify-content: space-between;
                padding: 8px 10px;
                border-bottom: 1px solid #eee;
            }

            td::before {
                content: attr(data-label);
                font-weight: bold;
                text-transform: capitalize;
                color: #2e7d32;
            }

            td:last-child {
                border-bottom: none;
            }
        }
    </style>
</head>

<body>
    <h2>Data Pembayaran SPP</h2>

    <a href="?page=tambah_pembayaran" class="tambah">+ Tambah Pembayaran</a>
    <br><br>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr style="background-color: #f2f2f2;">
            <th>No</th>
            <th>Nama Siswa</th>
            <th>Petugas</th>
            <th>Tanggal Bayar</th>
            <th>Bulan Dibayar</th>
            <th>Tahun Dibayar</th>
            <th>Nominal SPP (Rp)</th>
            <th>Jumlah Bayar (Rp)</th>
            <th>Sisa Pembayaran (Rp)</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        <?php
        include "../../config/koneksi.php";

        $query = "
SELECT 
    p.id_pembayaran, p.id_siswa, p.id_spp, p.tgl_bayar, p.bulan_dibayar, 
    p.tahun_dibayar, p.jumlah_bayar, p.status,
    s.nama AS nama_siswa, pt.nama_petugas, spp.nominal
FROM pembayaran p
LEFT JOIN siswa s ON p.id_siswa = s.id_siswa
LEFT JOIN petugas pt ON p.id_petugas = pt.id_petugas
LEFT JOIN spp ON p.id_spp = spp.id_spp
ORDER BY s.id_siswa, p.tahun_dibayar, p.bulan_dibayar, p.tgl_bayar ASC
";

        $result = mysqli_query($conn, $query);
        ?>

        <!-- HTML sama seperti sebelumnya, hanya ganti bagian PHP di dalam table -->

        <?php
        $no = 1;
        while ($data = mysqli_fetch_assoc($result)) {
            // ✅ SELALU ambil nominal SPP asli untuk setiap transaksi
            $nominal_sebelum = $data['nominal'];
            $sisa_bayar = $nominal_sebelum - $data['jumlah_bayar'];

            $nominal_fmt = number_format($nominal_sebelum, 0, ',', '.');
            $jumlah_fmt = number_format($data['jumlah_bayar'], 0, ',', '.');
            $sisa_fmt = number_format($sisa_bayar, 0, ',', '.');

            $warna = ($sisa_bayar <= 0) ? '#c7f9cc' : '#ffadad';
            $status = ($sisa_bayar <= 0) ? '✅ LUNAS' : '⚠️ BELUM LUNAS';

            echo "
    <tr style='background-color: {$warna};'>
        <td>{$no}</td>
        <td>{$data['nama_siswa']}</td>
        <td>{$data['nama_petugas']}</td>
        <td>{$data['tgl_bayar']}</td>
        <td>{$data['bulan_dibayar']}</td>
        <td>{$data['tahun_dibayar']}</td>
        <td>Rp {$nominal_fmt}</td>
        <td>Rp {$jumlah_fmt}</td>
        <td>Rp {$sisa_fmt}</td>
        <td><strong>{$status}</strong></td>
        <td>
            <a href='index.php?page=edit_pembayaran&id_pembayaran={$data['id_pembayaran']}'>Edit</a> | 
            <a href='hapus_pembayaran.php?id_pembayaran={$data['id_pembayaran']}' 
               onclick=\"return confirm('Yakin?');\">Hapus</a>
        </td>
    </tr>";
            $no++;
        }
        ?>
    </table>
</body>

</html>