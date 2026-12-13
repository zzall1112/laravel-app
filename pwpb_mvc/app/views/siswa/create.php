<!DOCTYPE html>
<html>
<head>
    <title>Tambah Siswa</title>
    <link rel="stylesheet" href="aseets/css/style.css">
</head>
<body>

<div class="login-box">
    <h2>Tambah Data Siswa</h2>

    <form method="POST" action="index.php?action=store">
        <label>NIS</label>
        <input type="text" name="nis" required placeholder="Masukkan NIS">

        <label>Nama</label>
        <input type="text" name="nama" required placeholder="Masukkan Nama">

        <label>Alamat</label>
        <input type="text" name="alamat" required placeholder="Masukkan Alamat">

        <button type="submit">Simpan</button>
        <a href="index.php" style="display:block; text-align:center; margin-top:15px; color:#555; text-decoration:none;">Kembali</a>
    </form>
</div>

</body>
</html>