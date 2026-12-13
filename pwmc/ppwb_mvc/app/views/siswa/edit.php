<!DOCTYPE html>
<html>
<head>
    <title>Edit Siswa</title>
</head>

<body>

    <h1>Edit Data Siswa</h1>

    <form action="index.php?action=update&id=<?php echo $siswa['id']; ?>" method="POST">

        <label>NIS:</label><br>
        <input type="text"
               name="nis"
               value="<?php echo htmlspecialchars($siswa['nis']); ?>"
               required>
        <br><br>

        <label>Nama:</label><br>
        <input type="text"
               name="nama"
               value="<?php echo htmlspecialchars($siswa['nama']); ?>"
               required>
        <br><br>

        <label>Alamat:</label><br>
        <textarea name="alamat"><?php echo htmlspecialchars($siswa['alamat']); ?></textarea>
        <br><br>

        <button type="submit">Update</button>

    </form>

    <br>

    <a href="index.php">Kembali</a>

</body>
</html>