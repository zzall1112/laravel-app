<?php
include "../../config/koneksi.php";

// Ambil data spp
$query = "SELECT * FROM spp ORDER BY id_spp ASC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data SPP - Sistem SPP</title>

    <style>
        

        h2 {
            color: #2e7d32;
        }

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

    <h2>Data SPP</h2>

    <p><a href="?page=tambah_spp" class="tambah">+ Tambah SPP</a></p>
    <br><br>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tahun</th>
                <th>Nominal</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            <?php
            $no = 1;
            if (mysqli_num_rows($result) > 0) {
                while ($data = mysqli_fetch_assoc($result)) {
                    echo "
                    <tr>
                        <td data-label='No'>{$no}</td>
                        <td data-label='Tahun'>{$data['tahun']}</td>
                        <td data-label='Nominal'>Rp " . number_format($data['nominal'], 0, ',', '.') . "</td>
                        <td data-label='Aksi'>
                            <a href='?page=edit_spp&id_spp={$data['id_spp']}'>Edit</a> |
                            <a href='hapus_spp.php?id_spp={$data['id_spp']}' onclick=\"return confirm('Yakin ingin menghapus data ini?');\">Hapus</a>
                        </td>
                    </tr>
                    ";
                    $no++;
                }
            } else {
                echo "<tr><td colspan='4'>Belum ada data SPP.</td></tr>";
            }
            ?>
        </tbody>
    </table>

</body>

</html>