<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="aseets/css/style.css">
</head>
<body>

<div class="login-box">
    <h2>Login</h2>
    <form method="POST" action="index.php?action=ceklogin">
        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <label>Akses Sebagai</label>
        <select name="role" required>
            <option value="">-- role --</option>
            <option value="admin">Admin</option>
            <option value="user">User</option>
        </select>

        <button type="submit">Login</button>
        <a href="index.php?action=register" class="btn-register">Tambah / Daftar User Baru</a>
    </form>
</div>

</body>
</html>