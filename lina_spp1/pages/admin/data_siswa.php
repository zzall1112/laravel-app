<?php
include "../../config/koneksi.php";

// Ambil data siswa beserta nama kelas, nominal, dan tahun
$query = mysqli_query($conn, "
    SELECT 
        siswa.nisn, 
        siswa.nis, 
        siswa.nama, 
        kelas.nama_kelas, 
        kelas.kompetensi_keahlian,
        spp.tahun, 
        siswa.alamat, 
        siswa.no_telp
    FROM siswa
    LEFT JOIN kelas ON siswa.id_kelas = kelas.id_kelas
    LEFT JOIN spp ON siswa.id_spp = spp.id_spp
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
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
    
</body>
</html>

<h2>Data Siswa</h2>

<!-- Tombol Tambah Data -->
<p><a href="?page=tambah_siswa" class="tambah">+ Tambah Siswa</a></p>

<table border="1" cellpadding="8" cellspacing="0">
    <tr style="background-color:#f2f2f2;">
        <th>No</th>
        <th>NISN</th>
        <th>NIS</th>
        <th>Nama</th>
        <th>Kelas</th>
        <th>Kompetensi Keahlian</th>
        <th>Alamat</th>
        <th>No. Telp</th>
        <th>Tahun</th>
        <th>Aksi</th>
    </tr>

    <?php
    $no = 1;
    while ($data = mysqli_fetch_assoc($query)) {
        echo "<tr>";
        echo "<td>" . $no++ . "</td>";
        echo "<td>" . $data['nisn'] . "</td>";
        echo "<td>" . $data['nis'] . "</td>";
        echo "<td>" . $data['nama'] . "</td>";
        echo "<td>" . $data['nama_kelas'] . "</td>";
        echo "<td>" . $data['kompetensi_keahlian'] . "</td>";
        echo "<td>" . $data['alamat'] . "</td>";
        echo "<td>" . $data['no_telp'] . "</td>";   
        echo "<td>" . $data['tahun'] . "</td>";
        echo "<td>
                <a href='?page=edit_siswa&nisn=" . $data['nisn'] . "'>Edit</a> |
                <a href='hapus_siswa.php?nisn=" . $data['nisn'] . "' onclick=\"return confirm(\'Yakin ingin menghapus data ini?\');\">Hapus</a>
              </td>";
        echo "</tr>";
    }

    if (mysqli_num_rows($query) == 0) {
        echo "<tr><td colspan='12' align='center'>Belum ada data siswa.</td></tr>";
    }
    ?>
</table>
