<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Siswa</title>
    <link rel="stylesheet" href="aseets/css/style.css">
</head>
<body>

<div class="login-box">
    <h2>Edit Data Siswa</h2>

    <form method="POST" action="index.php?action=update&id=<?= $siswa['id']; ?>">
        <label>NIS</label>
        <input type="text" name="nis" value="<?= $siswa['nis']; ?>" required>

        <label>Nama</label>
        <input type="text" name="nama" value="<?= $siswa['nama']; ?>" required>

        <label>Alamat</label>
        <input type="text" name="alamat" value="<?= $siswa['alamat']; ?>" required>

        <button type="submit">Update</button>
        <a href="index.php" style="display:block; text-align:center; margin-top:15px; color:#555; text-decoration:none;">Kembali</a>
    </form>
</div>

</body>
</html>