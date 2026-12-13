<?php
include 'koneksi.php';

// Menangkap nilai pencarian agar rapi
$keyword = "";
if (isset($_GET['cari']) && $_GET['cari'] != '') {
    $keyword = $_GET['cari'];
    // Query pencarian dengan LIKE
    $query = "SELECT * FROM tamu WHERE nama LIKE '%$keyword%' ORDER BY id DESC";
} else {
    // Query default jika kosong
    $query = "SELECT * FROM tamu ORDER BY id DESC";
}

$data = mysqli_query($conn, $query);
$no_urut = 1;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Guest Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style3.css">
    
    <meta name="viewport" content="width=1200">
</head>

<body>
    <div class="sidebar">
        <div class="profile">
            <img src="profile.jpg" alt="Profile">
        </div>

        <div class="menu" >
            <a href="dashboard_tamu.php" class="active">Dashboard</a>
        </div>
    </div>

    <div class="main">

        <div class="header-box">
            Guest Dashboard
        </div>

        <div class="header-box header-small" style="font-size: 18px; color: #555; background: #fff; padding: 10px 20px; border-radius: 15px; margin-bottom: 20px; width: fit-content; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">
            Attendance Data
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
            <a href="tambah_tamu.php?role=tamu" class="btn btn-add">+ Add</a>

            <form action="dashboard_tamu.php" method="GET" style="display: flex;">
                <input type="search" name="cari" placeholder="Search guest name..." 
                       value="<?= htmlspecialchars($keyword); ?>" 
                       oninput="if(this.value === '') { window.location.href='dashboard_tamu.php'; }"
                       style="padding: 8px 15px; border: 1px solid #ccc; border-radius: 5px 0 0 5px; outline: none; font-family: 'Quicksand', sans-serif; width: 250px;">
                <button type="submit" style="padding: 8px 15px; background: #c9a650; color: white; border: none; border-radius: 0 5px 5px 0; cursor: pointer; font-weight: bold; font-family: 'Quicksand', sans-serif;">Search</button>
            </form>
        </div>

        <div class="card-table" style="background: #ffffff; border-radius: 15px; padding: 20px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05); overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="background-color: #fadcd9; color: #a36158;">
                        <th style="padding: 15px; text-align: center; border-radius: 10px 0 0 10px;">NO</th>
                        <th style="padding: 15px;">Name</th>
                        <th style="padding: 15px;">Address</th>
                        <th style="padding: 15px;">Wishes</th>
                        <th style="padding: 15px; text-align: center;">Status</th>
                        <th style="padding: 15px; text-align: center; border-radius: 0 10px 10px 0;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($data) > 0) { ?>
                        <?php while ($row = mysqli_fetch_assoc($data)) { ?>
                            <tr style="border-bottom: 1px solid #eaeaea;">
                                <td style="padding: 15px; text-align: center;"><?= $no_urut++; ?></td>
                                <td style="padding: 15px;"><strong><?= htmlspecialchars($row['nama']); ?></strong></td>
                                <td style="padding: 15px;"><?= htmlspecialchars($row['alamat']); ?></td>
                                <td style="padding: 15px; font-style: italic; color: #555;">"<?= htmlspecialchars($row['ucapan']); ?>"</td>
                                
                                <td style="padding: 15px; text-align: center;">
                                    <?php 
                                    $status = strtolower($row['keterangan']);
                                    if ($status == 'hadir') {
                                        echo '<span style="background: #00e676; color: white; padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: bold; display: inline-block;">Attending</span>';
                                    } else if ($status == 'tidak hadir') {
                                        echo '<span style="background: #ff3d00; color: white; padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: bold; display: inline-block;">Not Attending</span>';
                                    } else {
                                        // Status kosong atau belum dikonfirmasi
                                        echo '<span style="background: #b0bec5; color: white; padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: bold; display: inline-block;">Unconfirmed</span>';
                                    }
                                    ?>
                                </td>
                                
                                <td style="padding: 15px; text-align: center;">
                                    <a href="edit_tamu.php?id=<?= $row['id'] ?>&role=tamu" class="btn btn-green">Edit</a>
                                </td>
                            </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="6" style="text-align:center; padding: 40px; color: #888;">
                                <?php if($keyword != '') { ?>
                                    Guest named <b>"<?= htmlspecialchars($keyword); ?>"</b> not found.
                                <?php } else { ?>
                                    No attendance data yet.
                                <?php } ?>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

    </div>
</body>

</html>
