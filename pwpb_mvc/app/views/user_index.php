<!DOCTYPE html>
<html>
<head>
    <title>Data User</title>
    <link rel="stylesheet" href="assetstabel/css/style.css">
</head>
<body>

<div class="container">
    <h2>Daftar User Terdaftar</h2>
    <p>Halo, <?= $_SESSION['nama']; ?></p>

    <div class="menu">
        <a class="btn" href="index.php?action=register">+ Tambah User Baru</a>
        <a class="btn" style="background:#555;" href="index.php?action=index">Kelola Data Siswa</a>
        <a class="btn logout" href="index.php?action=logout">Logout</a>
    </div>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Lengkap</th>
            <th>Username</th>
            <th>Role / Akses</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;
        foreach($data_user as $row) {
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $row['nama']; ?></td>
            <td><?= $row['username']; ?></td>
            <td><?= $row['role']; ?></td>
            <td>
                <a href="index.php?action=editUser&id=<?= $row['id']; ?>">Edit</a> |
                <a href="index.php?action=deleteUser&id=<?= $row['id']; ?>" onclick="return confirm('Yakin mau hapus user ini?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>