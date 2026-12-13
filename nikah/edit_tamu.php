<?php
session_start();
include 'koneksi.php';

// Mencegah error jika halaman dibuka tanpa ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>alert('Please select a guest first!'); window.history.back();</script>";
    exit;
}

$id = $_GET['id'];
// Tangkap role dari URL, default ke admin jika kosong
$role = isset($_GET['role']) ? $_GET['role'] : 'admin'; 

// AMBIL DATA
$data = mysqli_query($conn, "SELECT * FROM tamu WHERE id='$id'");
$d = mysqli_fetch_array($data);

// PROSES UPDATE
if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $ucapan = $_POST['ucapan'];
    $ket = $_POST['keterangan'];
    $role_pengedit = $_POST['role']; // Ambil role dari hidden input form

    mysqli_query($conn, "UPDATE tamu SET 
        nama='$nama',
        alamat='$alamat',
        ucapan='$ucapan',
        keterangan='$ket'
    WHERE id='$id'");

    // LOGIKA REDIRECT: Cek siapa yang mengedit
    if ($role_pengedit == 'tamu') {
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
    <title>Edit Guest</title>
    <link rel="stylesheet" href="style.css">
    
    <meta name="viewport" content="width=1200">
</head>

<body>

<div class="sidebar">
    <div class="profile">
         <img src="profile.jpg" alt="Profile">
    </div>
    <div class="menu">
        <a href="login.php" class="logout">Logout</a>
    </div>
</div>

<div class="main">

    <div class="card form">
        <h2>UPDATE GUEST DATA</h2>

        <form method="POST">
            <input type="hidden" name="role" value="<?= htmlspecialchars($role) ?>">

            <label>Name</label>
            <input type="text" name="nama" value="<?= htmlspecialchars($d['nama']) ?>" required>

            <label>Address</label>
            <input type="text" name="alamat" value="<?= htmlspecialchars($d['alamat']) ?>">

            <label>Wishes</label>
            <input type="text" name="ucapan" value="<?= htmlspecialchars($d['ucapan']) ?>">

            <label>Status</label>
            <select name="keterangan">
                <option value="hadir" <?= $d['keterangan']=='hadir'?'selected':'' ?>>Attending</option>
                <option value="tidak hadir" <?= $d['keterangan']=='tidak hadir'?'selected':'' ?>>Not Attending</option>
                <option value="belum dikonfirmasi" <?= $d['keterangan']=='belum dikonfirmasi'?'selected':'' ?>>Unconfirmed</option>
            </select>
            <div class="status-dot"></div>

            <br><br>

            <button type="submit" name="submit" class="btn-green">Confirm</button>
            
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
