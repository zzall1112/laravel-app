<!DOCTYPE html>
<html>
<head>
    <title>Tambah User / Register</title>
    <link rel="stylesheet" href="aseets/css/style.css">
</head>
<body>

<div class="login-box">
    <h2>Tambah User</h2>
    <form method="POST" action="index.php?action=storeRegister">
        <label>Nama Lengkap</label>
        <input type="text" name="nama" required placeholder="Masukkan Nama Lengkap">

        <label>Username</label>
        <input type="text" name="username" required placeholder="Masukkan Username">

        <label>Password</label>
        <input type="password" name="password" required placeholder="Masukkan Password">

        <label>Akses Sebagai</label>
        <select name="role" required>
            <option value="">-- Pilih Role --</option>
            <option value="admin">Admin</option>
            <option value="user">User</option>
        </select>

        <button type="submit">Daftar User</button>
        <a href="index.php?action=login" class="btn-kembali">Kembali ke Login</a>
    </form>
</div>

</body>
</html>