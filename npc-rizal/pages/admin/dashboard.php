<?php
require_once '../../config/database.php';
require_once '../../includes/header.php';
if ($_SESSION['role'] != 'admin') { header("Location: ../user/dashboard.php"); exit; }
require_once '../../includes/sidebar.php';

$total_siswa = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM siswa"));
$total_guru = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM guru"));
$total_kelas = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM kelas"));
$total_jurusan = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM jurusan"));
$siswa_terbaru = mysqli_query($conn, "SELECT * FROM siswa ORDER BY id DESC LIMIT 5");
?>

<h2>Dashboard Admin</h2>
<hr class="mb-3" style="border:0; border-top:1px solid #e5e7eb; margin-bottom:16px;">

<div class="card-grid">
   <div class="card-stat">
        <h4>Total Siswa</h4>
        <span><?= $total_siswa; ?></span>
    </div>
    <div class="card-stat">
        <h4>Total Guru</h4>
        <span><?= $total_guru; ?></span>
    </div>

</div>

<div class="table-container">
    <div class="table-header">
        <h4>Data Siswa Terbaru</h4>
    </div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>NIS</th>
                <th>Nama</th>
                <th>Kelas</th>
                <th>Jurusan</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; while ($row = mysqli_fetch_assoc($siswa_terbaru)): ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= htmlspecialchars($row['nis']); ?></td>
                <td><?= htmlspecialchars($row['nama']); ?></td>
                <td><?= htmlspecialchars($row['kelas']); ?></td>
                <td><?= htmlspecialchars($row['jurusan']); ?></td>
                <td><?= htmlspecialchars($row['status']); ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php require_once '../../includes/footer.php'; ?>