<?php
session_start();

// Cek apakah ada session login. Kalau tidak ada, tendang ke halaman login!
// (Sesuaikan nama $_SESSION['login'] dengan yang ada di proses_login.php kamu)
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

// Mengambil data statistik dari database (Tetap pakai bahasa Indonesia untuk query-nya)
$total = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tamu"));
$hadir = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tamu WHERE keterangan='hadir'"));
$tidak = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tamu WHERE keterangan='tidak hadir'"));
$belum = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tamu WHERE keterangan='belum dikonfirmasi'"));
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <meta name="viewport" content="width=1200">
    
    <style>
        /* Efek Berkilau (Glow) Warna Orange Keemasan */
        @keyframes neonGlow {
            0% { filter: drop-shadow(0 0 5px rgba(0, 0, 0, 0.1)); }
            50% { filter: drop-shadow(0 0 20px rgba(255, 165, 0, 0.6)); }
            100% { filter: drop-shadow(0 0 5px rgba(0, 0, 0, 0.1)); }
        }
        .grafik-berkilau {
            animation: neonGlow 3s infinite alternate;
        }
        
        /* Pengaturan Icon Gambar agar tidak gepeng */
        .icon-gambar {
            width: 50px;
            height: 50px;
            object-fit: contain;
        }

        /* Memastikan teks tegak dan rapi */
        .card-small div {
            font-style: normal !important;
            line-height: 1.2;
        }
    </style>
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
            <a href="logout.php" class="logout">Logout</a>
        </div>
    </div>

    <div class="main">

        <div class="header" style="width: 100%; max-width: 2000px; margin: 0 auto 30px auto;">
            Dashboard
        </div>

        <div class="cards" style="width: 100%; max-width: 1100px; margin: 0 auto 30px auto;">
            
            <div class="card-small">
                <div class="box" style="background: transparent;">
                    <img src="total.png" class="icon-gambar" alt="Total">
                </div>
                <div style="font-style: normal;">
                    Total<br>
                    <span style="font-size: 20px; color: #00a2ff; font-weight: bold;"><?= $total ?></span>
                </div>
            </div>

            <div class="card-small">
                <div class="box" style="background: transparent;">
                    <img src="hadir.png" class="icon-gambar" alt="Attending">
                </div>
                <div style="font-style: normal;">
                    Attending<br>
                    <span style="font-size: 20px; color: #00e676; font-weight: bold;"><?= $hadir ?></span>
                </div>
            </div>

            <div class="card-small">
                <div class="box" style="background: transparent;">
                    <img src="tidakhadir.png" class="icon-gambar" alt="Not Attending">
                </div>
                <div style="font-style: normal;">
                    Not Attending<br>
                    <span style="font-size: 20px; color: #ff3d00; font-weight: bold;"><?= $tidak ?></span>
                </div>
            </div>

            <div class="card-small">
                <div class="box" style="background: transparent;">
                    <img src="belumdikonfirmasi.png" class="icon-gambar" alt="Unconfirmed">
                </div>
                <div style="font-style: normal;">
                    Unconfirmed<br>
                    <span style="font-size: 20px; color: #b0bec5; font-weight: bold;"><?= $belum ?></span>
                </div>
            </div>

        </div>

        <div class="card" style="width: 100%; max-width: 1500px; min-height: 400px; margin: 0 auto; background: #ffffff; padding: 40px; display: flex; flex-direction: column; align-items: center; justify-content: center;">
            
            <h2 style="color: #a36158; margin-bottom: 30px; font-family: 'Quicksand', sans-serif; font-style: normal;">Guest Attendance Statistics</h2>
            
            <div style="width: 100%; max-width: 450px; position: relative;" class="grafik-berkilau">
                <canvas id="kehadiranChart"></canvas>
            </div>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const ctx = document.getElementById('kehadiranChart');

        Chart.defaults.color = '#555';
        Chart.defaults.font.family = "'Quicksand', sans-serif";
        Chart.defaults.font.style = 'normal';

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Attending', 'Not Attending', 'Unconfirmed'],
                datasets: [{
                    label: 'Guest Count',
                    data: [<?= $hadir ?>, <?= $tidak ?>, <?= $belum ?>],
                    backgroundColor: [
                        'rgba(0, 230, 118, 0.8)', 
                        'rgba(255, 61, 0, 0.8)',  
                        'rgba(176, 190, 197, 0.8)'
                    ],
                    borderColor: ['#00e676', '#ff3d00', '#b0bec5'],
                    borderWidth: 2,
                    borderRadius: 12,
                    borderSkipped: false
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: { 
                        beginAtZero: true,
                        grid: { display: false }
                    },
                    x: { 
                        grid: { display: false },
                        ticks: { font: { size: 14, weight: 'bold' } }
                    }
                }
            }
        });
    </script>

</body>
</html>
