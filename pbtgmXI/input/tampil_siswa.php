<?php
// Koneksi ke database
$conn = mysqli_connect("localhost", "root", "", "db_siswa");

// Cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Ambil semua data dari tabel siswa
$sql = "SELECT * FROM siswa";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Semua Siswa</title>
    <link rel="stylesheet" href="styleproses.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            text-align: center;
        }
        table {
            margin: 20px auto;
            border-collapse: collapse;
            width: 80%;
            background: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }
        th, td {
            padding: 10px;
            border: 1px solid #ccc;
        }
        th {
            background: #007bff;
            color: white;
        }
        tr:nth-child(even) {
            background: #f9f9f9;
        }
        .btn {
            background: #007bff;
            color: white;
            padding: 8px 16px;
            text-decoration: none;
            border-radius: 5px;
        }
        .btn:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>

    <h1>DATA SEMUA SISWA</h1>

    <table>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Kelas</th>
            <th>Alamat</th>
            <th>Jenis Kelamin</th>
            <th>Hobi</th>
        </tr>

        <?php
        if (mysqli_num_rows($result) > 0) {
            $no = 1;
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>$no</td>
                        <td>{$row['nama']}</td>
                        <td>{$row['kelas']}</td>
                        <td>{$row['alamat']}</td>
                        <td>{$row['jenis_kelamin']}</td>
                        <td>{$row['hobi']}</td>
                      </tr>";
                $no++;
            }
        } else {
            echo "<tr><td colspan='6'>Belum ada data siswa</td></tr>";
        }

        mysqli_close($conn);
        ?>
    </table>

    <a href="index.php" class="btn">← Kembali ke Form</a>

</body>
</html>
