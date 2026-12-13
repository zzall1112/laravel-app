<?php
session_start();
$koneksi = mysqli_connect("localhost", "root", "", "absensi_db");
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['email'], $_POST['password'])) {

    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    $cek = mysqli_query($koneksi, "SELECT * FROM admin_guru WHERE email='$email' AND password='$password'");

    if (mysqli_num_rows($cek) > 0) {
        $_SESSION['login'] = true;
        $_SESSION['email'] = $email;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "email atau Password salah!";
    }

}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Absensi SMK Informatika Sumedang</title>
    <style>
        /* Reset & Font */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }

        body {
            min-height: 100vh;
            background: url('pict/rps.jpeg') center/cover no-repeat;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.25);
            z-index: 1;
        }

        .container {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 400px;
            background: rgba(255, 255, 255, 0.95);
            padding: 30px 25px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
            text-align: center;
        }

        .container h1 {
            font-size: 22px;
            color: #333;
            margin-bottom: 10px;
        }

        .container p {
            font-size: 14px;
            color: #555;
            margin-bottom: 30px;
        }

        .logo {
            width: 80px;
            margin: 0 auto 25px;
            display: block;
        }

        .input-box {
            display: flex;
            align-items: center;
            background: #f2f2f2;
            border-radius: 8px;
            padding: 12px 10px;
            margin-bottom: 15px;
            transition: 0.3s;
        }

        .input-box img {
            width: 20px;
            margin-right: 10px;
            opacity: 0.6;
        }

        .input-box input {
            width: 100%;
            border: none;
            outline: none;
            background: transparent;
            font-size: 14px;
            color: #333;
        }

        .input-box:focus-within {
            box-shadow: 0 0 5px #4facfe;
        }

        .options {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .options a {
            color: #0047ab;
            text-decoration: none;
        }

        .login-btn {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 25px;
            background: linear-gradient(135deg, #4facfe, #00f2fe);
            font-size: 16px;
            color: #fff;
            cursor: pointer;
            transition: 0.3s;
        }

        .login-btn:hover {
            opacity: 0.9;
        }

        .error {
            color: red;
            margin-bottom: 15px;
            font-size: 14px;
        }

        label input {
            margin-right: 5px;
        }

    </style>
</head>
<body>
    <div class="overlay"></div>
    <div class="container">
        <img src="pict/logo.png" class="logo" alt="Logo SMK">
        <h1>Login Admin SMK Informatika Sumedang</h1>
        <p>Silakan masuk untuk mengelola dashboard <br>admin</p>

        <?php if(isset($error)) { echo "<p class='error'>$error</p>"; } ?>

        <form action="" method="post">
            <div class="input-box">
                <img src="pict/nis.png" alt="NIS">
                <input type="email" name="email" placeholder="email" required>
            </div>

            <div class="input-box">
                <img src="pict/pw.png" alt="Password">
                <input type="password" name="password" placeholder="Password" required>
            </div>

            <div class="options">
                <a href="login.php">login ke absensi</a>
            </div>
            <button type="submit" class="login-btn">Login</button>
        </form>
    </div>
</body>
</html>
