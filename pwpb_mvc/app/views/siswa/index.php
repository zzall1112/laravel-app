<!DOCTYPE html>
<html>
<head>
    <title>Data Siswa</title>
    <link rel="stylesheet" href="assetstabel/css/style.css">
</head>
<body>

<div class="container">
    <h2>Data Siswa</h2>
    <p>Selamat Datang, <?= $_SESSION['nama']; ?> (<b><?= $_SESSION['role']; ?></b>)</p>

    <div class="menu">
        <a class="btn" href="index.php?action=create">+ Tambah Data Siswa</a>
        
        <!-- Tombol khusus Admin untuk melihat/kelola user -->
        <?php if ($_SESSION['role'] == 'admin'): ?>
            <a class="btn" style="background:#4a69bd;" href="index.php?action=users">Kelola User</a>
        <?php endif; ?>

        <a class="btn logout" href="index.php?action=logout">Logout</a>
    </div>

    <table>
        <tr>
            <th>No</th>
            <th>NIS</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;
        foreach($data_siswa as $row) {
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $row['nis']; ?></td>
            <td><?= $row['nama']; ?></td>
            <td><?= $row['alamat']; ?></td>
            <td>
                <a href="index.php?action=edit&id=<?= $row['id']; ?>">Edit</a> |
                <a href="index.php?action=delete&id=<?= $row['id']; ?>" onclick="return confirm('Yakin hapus data?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>