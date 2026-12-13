<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "../../config/koneksi.php";
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Kelas</title>

    <style>
        /* ====== Tampilan Umum ====== */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f6fff8;
            margin: 0;
            padding: 30px;
            color: #2d3436;
        }

        h2 {
            text-align: center;
            color: #2e7d32;
            margin-bottom: 25px;
        }

        /* ====== Form Container ====== */
        form {
            max-width: 500px;
            margin: 0 auto;
            background: #ffffff;
            padding: 25px 30px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border-top: 6px solid #f1c40f;
        }

        /* ====== Label dan Input ====== */
        label {
            display: block;
            font-weight: 600;
            margin-bottom: 6px;
            color: #1b5e20;
        }

        input[type="text"],
        select {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 15px;
            border: 1px solid #c8e6c9;
            border-radius: 8px;
            box-sizing: border-box;
            transition: all 0.2s ease-in-out;
            font-size: 15px;
            background-color: #f9fff9;
        }

        input:focus,
        select:focus {
            border-color: #66bb6a;
            outline: none;
            box-shadow: 0 0 5px rgba(102, 187, 106, 0.5);
        }

        /* ====== Tombol ====== */
        button[type="submit"] {
            background: linear-gradient(135deg, #2ecc71, #f1c40f);
            color: white;
            font-weight: 600;
            border: none;
            border-radius: 8px;
            padding: 12px 20px;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
        }

        button[type="submit"]:hover {
            background: linear-gradient(135deg, #27ae60, #f39c12);
            transform: scale(1.02);
        }

        /* ====== Responsif ====== */
        @media (max-width: 600px) {
            body {
                padding: 15px;
            }

            form {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    <h2>Tambah Data Kelas</h2>

    <form method="post" action="simpan_kelas.php">
        <label>Nama Kelas:</label>
        <input type="text" name="nama_kelas" placeholder="Masukkan nama kelas" required>

        <label>Kompetensi Keahlian:</label>
        <input type="text" name="kompetensi_keahlian" placeholder="Masukkan kompetensi keahlian" required>

        <button type="submit" name="simpan">Simpan</button>
    </form>

</body>

</html>