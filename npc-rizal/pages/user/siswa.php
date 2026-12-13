<?php
require_once '../../config/database.php';
require_once '../../includes/header.php';
// Batasi hanya untuk role user (sesuaikan jika nama rolenya berbeda)
if ($_SESSION['role'] == 'admin') { header("Location: ../admin/dashboard.php"); exit; }
require_once '../../includes/sidebar.php';

// Proses Simpan / Update Data oleh User
if (isset($_POST['submit'])) {
    $id = $_POST['id'] ?? '';
    $nis = mysqli_real_escape_string($conn, $_POST['nis']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $jk = $_POST['jenis_kelamin'];
    $kelas = $_POST['kelas'];
    $jurusan = $_POST['jurusan'];
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $no_hp = $_POST['no_hp'];
    $status = $_POST['status'];

    if ($id == "") {
        $query = "INSERT INTO siswa (nis, nama, jenis_kelamin, kelas, jurusan, alamat, no_hp, status) VALUES ('$nis', '$nama', '$jk', '$kelas', '$jurusan', '$alamat', '$no_hp', '$status')";
    } else {
        $query = "UPDATE siswa SET nis='$nis', nama='$nama', jenis_kelamin='$jk', kelas='$kelas', jurusan='$jurusan', alamat='$alamat', no_hp='$no_hp', status='$status' WHERE id=$id";
    }

    if (mysqli_query($conn, $query)) {
        echo "<script>Swal.fire('Berhasil!', 'Data siswa berhasil disimpan.', 'success').then(() => { window.location='siswa.php'; });</script>";
    }
}

// Proses Hapus Data oleh User
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM siswa WHERE id = $id");
    echo "<script>Swal.fire('Terhapus!', 'Data siswa berhasil dihapus.', 'success').then(() => { window.location='siswa.php'; });</script>";
}

// Ambil Data untuk Diedit
$edit_data = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $edit_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM siswa WHERE id = $id"));
}
?>

<h2>Manajemen Data Siswa (User)</h2>
<hr class="mb-3" style="border:0; border-top:1px solid #e5e7eb; margin-bottom:16px;">

<div style="display: grid; grid-template-columns: 1fr 2fr; gap: 20px;">
    <!-- Form Input / Edit -->
    <div class="table-container" style="padding: 20px; height: fit-content;">
        <h4><?= isset($_GET['edit']) ? 'Edit Data Siswa' : 'Tambah Siswa Baru'; ?></h4>
        <form action="" method="POST" class="mb-3">
            <input type="hidden" name="id" value="<?= $edit_data['id'] ?? ''; ?>">
            <div class="form-group"><label>NIS</label><input type="text" name="nis" class="form-control" value="<?= $edit_data['nis'] ?? ''; ?>" required></div>
            <div class="form-group"><label>Nama Lengkap</label><input type="text" name="nama" class="form-control" value="<?= $edit_data['nama'] ?? ''; ?>" required></div>
            <div class="form-group"><label>Jenis Kelamin</label>
                <select name="jenis_kelamin" class="form-control" required>
                    <option value="L" <?= (isset($edit_data) && $edit_data['jenis_kelamin'] == 'L') ? 'selected' : ''; ?>>Laki-laki</option>
                    <option value="P" <?= (isset($edit_data) && $edit_data['jenis_kelamin'] == 'P') ? 'selected' : ''; ?>>Perempuan</option>
                </select>
            </div>
            <div class="form-group"><label>Kelas</label><input type="text" name="kelas" class="form-control" value="<?= $edit_data['kelas'] ?? ''; ?>" required></div>
            <div class="form-group"><label>Jurusan</label><input type="text" name="jurusan" class="form-control" value="<?= $edit_data['jurusan'] ?? ''; ?>" required></div>
            <div class="form-group"><label>Alamat</label><textarea name="alamat" class="form-control"><?= $edit_data['alamat'] ?? ''; ?></textarea></div>
            <div class="form-group"><label>No HP</label><input type="text" name="no_hp" class="form-control" value="<?= $edit_data['no_hp'] ?? ''; ?>"></div>
            <div class="form-group"><label>Status</label>
                <select name="status" class="form-control" required>
                    <option value="Aktif" <?= (isset($edit_data) && $edit_data['status'] == 'Aktif') ? 'selected' : ''; ?>>Aktif</option>
                    <option value="Lulus" <?= (isset($edit_data) && $edit_data['status'] == 'Lulus') ? 'selected' : ''; ?>>Lulus</option>
                    <option value="Keluar" <?= (isset($edit_data) && $edit_data['status'] == 'Keluar') ? 'selected' : ''; ?>>Keluar</option>
                </select>
            </div>
            <button type="submit" name="submit" class="btn">Simpan Data</button>
            <?php if(isset($_GET['edit'])): ?>
                <a href="siswa.php" class="btn btn-danger" style="margin-top: 8px; text-align:center; display:block; text-decoration: none;">Batal</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Tabel Data & Tombol Aksi -->
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIS</th>
                    <th>Nama</th>
                    <th>Kelas</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                $data = mysqli_query($conn, "SELECT * FROM siswa");
                if (mysqli_num_rows($data) > 0):
                    while ($row = mysqli_fetch_assoc($data)): 
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($row['nis']); ?></td>
                    <td><?= htmlspecialchars($row['nama']); ?></td>
                    <td><?= htmlspecialchars($row['kelas']); ?></td>
                    <td>
                        <a href="siswa.php?edit=<?= $row['id']; ?>" class="btn btn-sm btn-success" style="text-decoration: none;">Edit</a>
                        <button onclick="konfirmasiHapus('siswa.php?hapus=<?= $row['id']; ?>')" class="btn btn-sm btn-danger" type="button">Hapus</button>
                    </td>
                </tr>
                <?php 
                    endwhile; 
                else:
                ?>
                <tr>
                    <td colspan="5" style="text-align: center; color: #6b7280; padding: 20px;">Belum ada data siswa.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>