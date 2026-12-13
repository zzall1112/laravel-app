<!DOCTYPE html>
<html>
<head>
    <title>Login</title>

    <!-- Font biar mirip -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins&family=Playfair+Display&display=swap" rel="stylesheet">

   <link rel="stylesheet" href="style_login.css">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
    <body style="background: url('bg.jpeg') no-repeat center center fixed; background-size: cover;"></body>

<div class="card login">
    <h1>LOGIN</h1>

    <form action="proses_login.php" method="POST">
        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button class="btn-green">Login</button>
        <button type="reset" class="btn-red">Reset</button>
    </form>
</div>

</body>
</html>