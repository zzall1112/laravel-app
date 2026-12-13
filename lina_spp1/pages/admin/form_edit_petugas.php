<?php
include "../../config/koneksi.php";

// Ambil ID petugas dari URL
$id = $_GET['id_petugas'];

// Ambil data petugas dari database berdasarkan ID
$query = mysqli_query($conn, "SELECT * FROM petugas WHERE id_petugas='$id'");
$data = mysqli_fetch_assoc($query);

// Jika data tidak ditemukan
if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='index.php?page=data_petugas';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
       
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
    
</body>
</html>

<body>
    <h2>Edit Data Petugas</h2>

    <form method="post" action="edit_petugas.php">
        <input type="hidden" name="id_petugas" value="<?= $data['id_petugas']; ?>">

        <label>Nama Petugas:</label><br>
        <input type="text" name="nama_petugas" value="<?= $data['nama_petugas']; ?>" required><br><br>

        <label>Username:</label><br>
        <input type="text" name="username" value="<?= $data['username']; ?>" required><br><br>

        <label>Password (kosongkan jika tidak diubah):</label><br>
        <input type="password" name="password"><br><br>

        <label>Level:</label><br>
        <select name="level" required>
            <option value="">-- Pilih Level --</option>
            <option value="administrator" <?= ($data['level'] == 'administrator') ? 'selected' : ''; ?>>Administrator
            </option>
            <option value="petugas" <?= ($data['level'] == 'petugas') ? 'selected' : ''; ?>>Petugas</option>
        </select><br><br>

        <button type="submit" name="update">Update</button>
    </form>

</body>

</html>