<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
    <link rel="stylesheet" href="aseets/css/style.css">
</head>
<body>

<div class="login-box">
    <h2>Edit User</h2>

    <form method="POST" action="index.php?action=updateUser&id=<?= $user['id']; ?>">
        <label>Nama Lengkap</label>
        <input type="text" name="nama" value="<?= $user['nama']; ?>" required>

        <label>Username</label>
        <input type="text" name="username" value="<?= $user['username']; ?>" required>

        <label>Password (Kosongkan jika tidak diubah)</label>
        <input type="password" name="password" placeholder="Masukkan password baru">

        <label>Akses Sebagai</label>
        <select name="role" required>
            <option value="admin" <?= $user['role'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
            <option value="user" <?= $user['role'] == 'user' ? 'selected' : ''; ?>>User</option>
        </select>

        <button type="submit">Update User</button>
        <a href="index.php?action=users" class="btn-kembali">Batal / Kembali</a>
    </form>
</div>

</body>
</html>