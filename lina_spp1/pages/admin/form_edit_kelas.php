<?php
include "../../config/koneksi.php";

// Pastikan ada ID kelas di URL
if (!isset($_GET['id_kelas'])) {
    echo "<script>alert('ID kelas tidak ditemukan!'); window.location='data_kelas.php';</script>";
    exit;
}

$id_kelas = $_GET['id_kelas'];

// Ambil data kelas dari database
$query = mysqli_query($conn, "SELECT * FROM kelas WHERE id_kelas = '$id_kelas'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "<script>alert('Data kelas tidak ditemukan!'); window.location='data_kelas.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Kelas</title>

    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #e8f5e9, #fffde7);
            margin: 0;
            padding: 40px;
            color: #2e3d2f;
        }

        h2 {
            text-align: center;
            color: #2e7d32;
            margin-bottom: 25px;
        }

        form {
            background: #ffffff;
            max-width: 500px;
            margin: 0 auto;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border-top: 6px solid #cddc39;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #33691e;
        }

        input[type="text"],
        select {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 18px;
            border: 1px solid #c5e1a5;
            border-radius: 8px;
            box-sizing: border-box;
            font-size: 15px;
            transition: 0.3s;
            background-color: #f9fff9;
        }

        input:focus {
            border-color: #8bc34a;
            outline: none;
            box-shadow: 0 0 6px rgba(139, 195, 74, 0.5);
        }

        button {
            background: linear-gradient(135deg, #4caf50, #cddc39);
            color: #1b5e20;
            font-weight: bold;
            border: none;
            border-radius: 8px;
            padding: 12px 18px;
            cursor: pointer;
            transition: 0.3s ease;
            width: 100%;
        }

        button:hover {
            background: linear-gradient(135deg, #388e3c, #afb42b);
            color: white;
        }

        @media (max-width: 600px) {
            body {
                padding: 20px;
            }

            form {
                padding: 25px;
            }
        }
    </style>
</head>

<body>

    <h2>Edit Data Kelas</h2>

    <form action="edit_kelas.php" method="post">
        <input type="hidden" name="id_kelas" value="<?= $data['id_kelas']; ?>">

        <label>Nama Kelas:</label>
        <input type="text" name="nama_kelas" value="<?= $data['nama_kelas']; ?>" required>

        <label>Kompetensi Keahlian:</label>
        <input type="text" name="kompetensi_keahlian" value="<?= $data['kompetensi_keahlian']; ?>" required>

        <button type="submit" name="update">Simpan Perubahan</button>
    </form>

</body>

</html>