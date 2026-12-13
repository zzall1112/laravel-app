<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';
// Ambil data dari tabel tamu
$data = mysqli_query($conn, "SELECT * FROM tamu ORDER BY id DESC");
// Variabel untuk nomor urut
$no_urut = 1; 
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Tamu</title>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>
    <div class="sidebar">
        <div class="profile">
             <img src="profile.jpeg" alt="">
        </div>

        <div class="menu">
            <a href="dashboard.php">Dashboard</a>
            <a href="tamu.php">Kelola Data</a>
            <a href="laporan.php">Laporan</a>
            <a href="login.php" class="logout">Logout</a>
        </div>
    </div>

    <div class="main">
        <div class="header">Data Tamu</div>

        <a href="tambah_tamu.php" class="btn btn-add">+ Add</a>

        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>NO</th>
                        <th>Nama</th>
                        <th>Alamat</th>
                        <th>Ucapan</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($d = mysqli_fetch_array($data)) { ?>
                    <tr>
                        <td><?= $no_urut++ ?></td> <td><?= $d['nama'] ?></td>
                        <td><?= $d['alamat'] ?></td>
                        <td><?= $d['ucapan'] ?></td>
                        <td><?= $d['keterangan'] ?></td>
                        <td>
                            <a href="edit_tamu.php?id=<?= $d['id'] ?>" class="btn btn-green">Edit</a>
                            <a href="hapus.php?id=<?= $d['id'] ?>" class="btn btn-red" onclick="return confirm('Yakin ingin menghapus tamu ini?');">Hapus</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>