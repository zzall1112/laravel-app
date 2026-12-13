<?php
include "../../config/koneksi.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Siswa - Sistem Pembayaran SPP</title>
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
<h2>Tambah Data Siswa</h2>

<form method="post" action="simpan_siswa.php">
    <label>NISN:</label><br>
    <input type="text" name="nisn" required><br><br>

    <label>NIS:</label><br>
    <input type="text" name="nis" required><br><br>

    <label>Nama Siswa:</label><br>
    <input type="text" name="nama" required><br><br>

    <label>Kelas:</label><br>
    <select name="id_kelas" required>
        <option value="">-- Pilih Kelas --</option>
        <?php
        $kelas = mysqli_query($conn, "SELECT * FROM kelas");
        while ($k = mysqli_fetch_assoc($kelas)) {
            echo "<option value='{$k['id_kelas']}'>{$k['nama_kelas']}</option>";
        }
        ?>
    </select><br><br>

    <label>Alamat:</label><br>
    <textarea name="alamat" rows="3" cols="30" required></textarea><br><br>

    <label>No. Telepon:</label><br>
    <input type="text" name="no_telp"><br><br>

    <label>SPP:</label><br>
    <select name="id_spp" required>
        <option value="">-- Pilih SPP --</option>
        <?php
        $spp = mysqli_query($conn, "SELECT * FROM spp");
        while ($s = mysqli_fetch_assoc($spp)) {
            $nominal = number_format($s['nominal'], 0, ',', '.');
            echo "<option value='{$s['id_spp']}'>{$s['tahun']} - Rp{$nominal}</option>";
        }
        ?>
    </select><br><br>

    <label>Username:</label><br>
    <input type="text" name="username" required><br><br>

    <label>Password:</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit" name="simpan">Simpan</button>
</form>

</body>
</html>
