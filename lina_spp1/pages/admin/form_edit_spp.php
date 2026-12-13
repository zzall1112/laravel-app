<?php
include "../../config/koneksi.php";

$id_spp = $_GET['id_spp'];
$query = mysqli_query($conn, "SELECT * FROM spp WHERE id_spp='$id_spp'");
$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit SPP - Sistem SPP</title>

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

        input[type="number"] {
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

        .btn-group {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }

        a.kembali {
            text-decoration: none;
            background: #bdbdbd;
            color: #333;
            padding: 12px 18px;
            border-radius: 8px;
            text-align: center;
            flex: 1;
            transition: 0.3s;
        }

        a.kembali:hover {
            background: #9e9e9e;
            color: white;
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
            flex: 1;
        }

        button:hover {
            background: linear-gradient(135deg, #388e3c, #afb42b);
            color: white;
        }

        @media (max-width: 600px) {
            form {
                padding: 25px;
            }

            .btn-group {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<h2>Edit Data SPP</h2>

<form method="POST" action="edit_spp.php">

    <input type="hidden" name="id_spp" value="<?php echo $data['id_spp']; ?>">

    <label>Tahun:</label>
    <input type="number" name="tahun" value="<?php echo $data['tahun']; ?>" required>

    <label>Nominal:</label>
    <input type="number" name="nominal" value="<?php echo $data['nominal']; ?>" required>

    <div class="btn-group">
        <a href="index.php?page=data_spp" class="kembali">Kembali</a>
        <button type="submit" name="update">Update</button>
    </div>

</form>

</body>
</html>