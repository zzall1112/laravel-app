<?php
include "../../config/koneksi.php";

// Ambil data dari tabel petugas
$query = mysqli_query($conn, "SELECT * FROM petugas");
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

<h2>Data Petugas</h2>

<!-- Tombol Tambah Data -->
<p><a href="?page=tambah_petugas" class="tambah">+ Tambah Petugas</a></p>

<table border="1" cellpadding="8" cellspacing="0">
    <tr style="background-color:#f2f2f2;">
        <th>No</th>
        <th>Nama Petugas</th>
        <th>Username</th>
        <th>Level</th>
        <th>Aksi</th>
    </tr>

    <?php
    $no = 1;
    while ($data = mysqli_fetch_assoc($query)) {
        echo "<tr>";
        echo "<td>" . $no++ . "</td>";
        echo "<td>" . $data['nama_petugas'] . "</td>";
        echo "<td>" . $data['username'] . "</td>";
        echo "<td>" . ucfirst($data['level']) . "</td>";
        echo "<td>
                <a href='?page=edit_petugas&id_petugas=" . $data['id_petugas'] . "'> Edit</a> |
                <a href='hapus_petugas.php?id_petugas=" . $data['id_petugas'] . "' onclick=\"return confirm('Yakin ingin menghapus data ini?');\"> Hapus</a>
              </td>";
        echo "</tr>";
    }

    if (mysqli_num_rows($query) == 0) {
        echo "<tr><td colspan='5' align='center'>Belum ada data petugas.</td></tr>";
    }
    ?>
</table>