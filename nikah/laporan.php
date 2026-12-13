<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';
// Ambil data dari tabel tamu untuk ditampilkan di laporan
$data = mysqli_query($conn, "SELECT * FROM tamu ORDER BY id DESC");
$no_urut = 1; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Attendance Report</title>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    
    <meta name="viewport" content="width=1200">
</head>

<body>
    <div class="sidebar">
        <div class="profile">
             <img src="profile.jpg" alt="Profile">
        </div>

        <div class="menu">
            <a href="dashboard.php">Dashboard</a>
            <a href="Kelola_Data.php">Manage Data</a>
            <a href="laporan.php">Reports</a>
            <a href="login.php" class="logout">Logout</a>
        </div>
    </div>

    <div class="main">
        
        <div class="header" style="width: 100%; text-align: left; box-sizing: border-box; margin-bottom: 20px;">
            Reports
        </div>

        <div style="background: #ffffff; padding: 10px 25px; border-radius: 20px; font-weight: 700; width: fit-content; margin-bottom: 20px; box-shadow: 0 4px 6px rgba(0,0,0,0.02); color: #555;">
            Attendance Data
        </div>

        <div class="card" style="width: 100%; box-sizing: border-box; overflow-x: auto; border-radius: 15px; padding: 20px; background: #ffffff;">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="background-color: #f9f9f9;">
                        <th style="padding: 15px; text-align: center;">NO</th>
                        <th style="padding: 15px;">Name</th>
                        <th style="padding: 15px;">Address</th>
                        <th style="padding: 15px;">Wishes</th>
                        <th style="padding: 15px; text-align: center;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($d = mysqli_fetch_array($data)) { ?>
                    <tr style="border-bottom: 1px solid #eaeaea;">
                        <td style="padding: 15px; text-align: center;"><?= $no_urut++ ?></td>
                        <td style="padding: 15px;"><strong><?= htmlspecialchars($d['nama']) ?></strong></td>
                        <td style="padding: 15px;"><?= htmlspecialchars($d['alamat']) ?></td>
                        <td style="padding: 15px; font-style: italic; color: #555;">"<?= htmlspecialchars($d['ucapan']) ?>"</td>
                        <td style="padding: 15px; text-align: center;">
                            <?php 
                            $status = strtolower($d['keterangan']);
                            if ($status == 'hadir') {
                                echo '<span style="background: #00e676; color: white; padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: bold; display: inline-block;">Attending</span>';
                            } else if ($status == 'tidak hadir') {
                                echo '<span style="background: #ff3d00; color: white; padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: bold; display: inline-block;">Not Attending</span>';
                            } else {
                                echo '<span style="background: #b0bec5; color: white; padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: bold; display: inline-block;">Unconfirmed</span>';
                            }
                            ?>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

    </div>
</body>
</html>
