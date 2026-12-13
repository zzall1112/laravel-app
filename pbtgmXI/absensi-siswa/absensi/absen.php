<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include "koneksi.php";

// Hitung statistik
$hadir = $izin = $sakit = $alfa = 0;
$q = mysqli_query($koneksi, "SELECT status FROM absensi");
while ($row = mysqli_fetch_assoc($q)) {
    if ($row['status'] == 'Hadir')
        $hadir++;
    elseif ($row['status'] == 'Izin')
        $izin++;
    elseif ($row['status'] == 'Sakit')
        $sakit++;
    elseif ($row['status'] == 'Alfa')
        $alfa++;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Absen</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial
        }

        body {
            min-height: 100vh;
            background: url('pict/rps.jpeg') center/cover;
            display: flex;
            justify-content: center;
            align-items: center
        }

        .container {
            width: 420px;
            background: rgba(255, 255, 255, .2);
            backdrop-filter: blur(1px);
            padding: 20px;
            border-radius: 16px
        }

        h2 {
            text-align: center;
            margin-bottom: 15px
        }

        .stats {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 15px
        }

        /* CARD */
        .card-link {
            text-decoration: none;
            color: inherit
        }

        .card {
            padding: 14px;
            border-radius: 14px;
            color: #fff;
            background: linear-gradient(135deg, #4facfe, #00f2fe);
            cursor: pointer;
            transition: .3s
        }

        .card:hover {
            transform: scale(1.05);
            opacity: .9
        }

        .card h1 {
            font-size: 32px
        }

        .card p {
            font-size: 13px
        }

        label {
            font-weight: bold;
            font-size: 14px
        }

        input,
        select {
            width: 100%;
            padding: 10px;
            margin: 6px 0 12px;
            border: none;
            border-radius: 8px
        }

        button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 10px;
            color: #fff;
            font-size: 16px;
            background: linear-gradient(135deg, #4facfe, #00f2fe);
            margin-bottom: 8px
        }

        .logout {
            background: linear-gradient(135deg, #ff4e50, #f00000)
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Form Absen</h2>

        <!-- CARD STATISTIK -->
        <div class="stats">
            <a href="hadir.php" class="card-link">
                <div class="card">
                    <h1><?= $hadir ?></h1>
                    <p>Total Kehadiran</p>
                </div>
            </a>

            <a href="izin.php" class="card-link">
                <div class="card">
                    <h1><?= $izin ?></h1>
                    <p>Total Izin</p>
                </div>
            </a>

            <a href="sakit.php" class="card-link">
                <div class="card">
                    <h1><?= $sakit ?></h1>
                    <p>Total Sakit</p>
                </div>
            </a>

            <a href="alfa.php" class="card-link">
                <div class="card">
                    <h1><?= $alfa ?></h1>
                    <p>Total Alfa</p>
                </div>
            </a>
        </div>

        <!-- FORM ABSEN -->
        <form method="post" action="simpan.php">
            <label>Nama</label>
            <input type="text" name="nama" required>

            <label>Kelas</label>
            <input type="text" name="kelas" value="XI RPL 2">

            <label>Status Kehadiran</label>
            <select name="status">
                <option>Hadir</option>
                <option>Izin</option>
                <option>Sakit</option>
                <option>Alfa</option>
            </select>

            <button name="checkin" formaction="login.php">Check-in</button>
            <button type="reset">Reset</button>
            <button type="button" class="logout" onclick="location.href='logout.php'">Logout</button>
        </form>
    </div>
</body>

</html>