<?php
require_once '../../config/database.php';
require_once '../../includes/header.php';
if ($_SESSION['role'] != 'admin') { header("Location: ../user/dashboard.php"); exit; }
require_once '../../includes/sidebar.php';

// Proses Simpan / Update Data Guru
if (isset($_POST['submit'])) {
    $id = $_POST['id'] ?? '';
    $nip = mysqli_real_escape_string($conn, $_POST['nip']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $mapel = mysqli_real_escape_string($conn, $_POST['mapel']);
    $no_hp = mysqli_real_escape_string($conn, $_POST['no_hp']);

    if ($id == "") {
        $query = "INSERT INTO guru (nip, nama, mapel, no_hp) VALUES ('$nip', '$nama', '$mapel', '$no_hp')";
    } else {
        $query = "UPDATE guru SET nip='$nip', nama='$nama', mapel='$mapel', no_hp='$no_hp' WHERE id=$id";
    }

    if (mysqli_query($conn, $query)) {
        echo "<script>Swal.fire('Berhasil!', 'Data guru berhasil disimpan.', 'success').then(() => { window.location='guru.php'; });</script>";
    }
}

// Proses Hapus Data Guru
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM guru WHERE id = $id");
    echo "<script>Swal.fire('Terhapus!', 'Data guru berhasil dihapus.', 'success').then(() => { window.location='guru.php'; });</script>";
}

// Ambil Data untuk Diedit
$edit_data = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $edit_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM guru WHERE id = $id"));
}
?>

<h2>Manajemen Data Guru (Admin)</h2>
<hr class="mb-3" style="border:0; border-top:1px solid #e5e7eb; margin-bottom:16px;">

<div style="display: grid; grid-template-columns: 1fr 2fr; gap: 20px; align-items: start;">
    
    <!-- Kolom Form (Kiri) -->
    <div class="table-container" style="padding: 20px; max-height: calc(100vh - 160px); overflow-y: auto;">
        <h4 style="margin-bottom: 16px; color: var(--primary);"><?= isset($_GET['edit']) ? 'Edit Data Guru' : 'Tambah Guru Baru'; ?></h4>
        <form action="" method="POST">
            <input type="hidden" name="id" value="<?= $edit_data['id'] ?? ''; ?>">
            <div class="form-group"><label>NIP</label><input type="text" name="nip" class="form-control" value="<?= $edit_data['nip'] ?? ''; ?>" required></div>
            <div class="form-group"><label>Nama Lengkap & Gelar</label><input type="text" name="nama" class="form-control" value="<?= $edit_data['nama'] ?? ''; ?>" required></div>
            <div class="form-group"><label>Mata Pelajaran</label><input type="text" name="mapel" class="form-control" value="<?= $edit_data['mapel'] ?? ''; ?>" required></div>
            <div class="form-group"><label>No HP</label><input type="text" name="no_hp" class="form-control" value="<?= $edit_data['no_hp'] ?? ''; ?>"></div>
            
            <button type="submit" name="submit" class="btn" style="margin-top: 10px;">Simpan Data</button>
            <?php if(isset($_GET['edit'])): ?>
                <a href="guru.php" class="btn btn-danger" style="margin-top: 8px; text-align:center; display:block; text-decoration:none;">Batal</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Kolom Tabel Data & Tombol Aksi (Kanan) -->
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIP</th>
                    <th>Nama</th>
                    <th>Mapel</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                
                <?php 
                $no = 1;
                $data = mysqli_query($conn, "SELECT * FROM guru");
                if (mysqli_num_rows($data) > 0):
                    while ($row = mysqli_fetch_assoc($data)): 
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($row['nip']); ?></td>
                    <td><?= htmlspecialchars($row['nama']); ?></td>
                    <td><?= htmlspecialchars($row['mapel']); ?></td>
                    <td>
                        <a href="guru.php?edit=<?= $row['id']; ?>" class="btn btn-sm btn-success" style="text-decoration:none;">Edit</a>
                        <button onclick="konfirmasiHapus('guru.php?hapus=<?= $row['id']; ?>')" class="btn btn-sm btn-danger" type="button">Hapus</button>
                    </td>
                </tr>
                <?php 
                    endwhile; 
                else:
                ?>
                <tr>
                    <td colspan="5" style="text-align: center; color: #6b7280; padding: 20px;">Belum ada data guru.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>