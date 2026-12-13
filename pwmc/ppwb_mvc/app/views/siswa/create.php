<!DOCTYPE html>
<html>
<head>
    <title>Tambah Siswa</title>
</head>

<body>

    <h1>Tambah Data Siswa</h1>

    <form action="index.php?action=store" method="POST">

        <label>NIS:</label><br>
        <input type="text" name="nis" required>
        <br><br>

        <label>Nama:</label><br>
        <input type="text" name="nama" required>
        <br><br>

        <label>Alamat:</label><br>
        <textarea name="alamat"></textarea>
        <br><br>

        <button type="submit">Simpan</button>

    </form>

    <br>

    <a href="index.php">Kembali</a>

</body>
</html>