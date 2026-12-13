<?php
session_start();
include 'koneksi.php';

// 1. Tangkap 'role' dari URL. Jika lewat URL tidak ada, default-nya 'admin'
$role = isset($_GET['role']) ? $_GET['role'] : 'admin';

// 2. PROSES SIMPAN KE DATABASE
if (isset($_POST['submit'])) {
    // Sanitasi input agar aman
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $ucapan = mysqli_real_escape_string($conn, $_POST['ucapan']);
    $ket = mysqli_real_escape_string($conn, $_POST['keterangan']);
    
    // Tangkap role dari form hidden
    $role_penginput = $_POST['role']; 

    $query = "INSERT INTO tamu (nama, alamat, ucapan, keterangan) 
              VALUES ('$nama', '$alamat', '$ucapan', '$ket')";
    
    mysqli_query($conn, $query);

    // 3. LOGIKA REDIRECT PINTAR
    if ($role_penginput == 'tamu') {
        header("Location: dashboard_tamu.php");
    } else {
        header("Location: tamu.php");
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Guest Data</title>
    <link rel="stylesheet" href="style.css">
    
    <meta name="viewport" content="width=1200">
</head>
<body>

<div class="sidebar">
    <div class="profile">
         <img src="profile.jpg" alt="Profile">
    </div>
    <div class="menu">
        <a href="index.php" class="logout">Back to Invitation</a>
    </div>
</div>

<div class="main">
    <div class="card form">
        <h2>ADD ATTENDANCE DATA</h2>

        <form method="POST">
            <input type="hidden" name="role" value="<?= htmlspecialchars($role) ?>">
            <input type="hidden" name="keterangan" value="hadir">

            <label>Name</label>
            <input type="text" name="nama" required placeholder="Enter Guest Name...">

            <label>Address</label>
            <input type="text" name="alamat" placeholder="Enter City/Address...">

            <label>Wishes & Prayers</label>
            <input type="text" name="ucapan" placeholder="Write your wedding wishes...">

            <label>Status</label>
            <input type="text" value="Attending" readonly style="background: #eee; cursor: not-allowed; font-weight: bold; color: #28a745;">
            <div class="status-dot" style="background: #28a745;"></div>

            <br><br>

            <button type="submit" name="submit" class="btn-green">Save Data</button>
            
            <?php if($role == 'tamu'): ?>
                <a href="dashboard_tamu.php" class="btn-red">Cancel</a>
            <?php else: ?>
                <a href="tamu.php" class="btn-red">Cancel</a>
            <?php endif; ?>

        </form>
    </div>
</div>

</body>
</html>
