<?php
include 'koneksi.php';
$data = mysqli_query($conn, "SELECT * FROM tamu ORDER BY id DESC");
$no_urut = 1;
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard Tamu</title>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style2.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>
    <div class="sidebar">
        <div class="profile">
            <img src="profile.jpeg" alt="Profile">
        </div>

        <div class="menu" >
            <a href="dashboard_tamu.php" class="active">Dashboard</a>
        </div>
    </div>

    <div class="main">

        <div class="header-box">
            Dashboard Tamu
        </div>

        <div class="header-box header-small">
            Data Kehadiran
        </div>

        <div class="card-table">
            <table>
                <thead>
                    <tr>
                        <th>NO</th>
                        <th>Nama</th>
                        <th>Alamat</th>
                        <th>Ucapan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($data) > 0) { ?>
                        <?php while ($row = mysqli_fetch_assoc($data)) { ?>
                            <tr>
                                <td><?= $no_urut++; ?></td>
                                <td><?= $row['nama']; ?></td>
                                <td><?= $row['alamat']; ?></td>
                                <td><?= $row['ucapan']; ?></td>
                            </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="4" style="text-align:center;">Belum ada data</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

    </div>
</body>

</html>