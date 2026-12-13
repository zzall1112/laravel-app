<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Pembayaran SPP</title>
    <style>
        /* RESET DASAR */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Poppins", sans-serif;
        }

        /* BACKGROUND GRADIENT BERGERAK (HIJAU-KUNING PASTEL) */
        body {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #a8e6cf, #dcedc1, #fff9c4, #f0f4c3);
            background-size: 300% 300%;
            animation: gradientMove 10s ease infinite;
        }

        /* ANIMASI BACKGROUND */
        @keyframes gradientMove {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        /* FORM LOGIN */
        form {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(15px);
            border-radius: 20px;
            padding: 40px 35px;
            width: 350px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            text-align: center;
            color: #33691e;
            animation: fadeIn 0.8s ease;
        }

        /* ANIMASI MASUK */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-15px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* JUDUL */
        form h2 {
            font-size: 26px;
            font-weight: 700;
            margin-bottom: 25px;
            color: #33691e;
            letter-spacing: 1px;
        }

        /* LABEL */
        form label {
            display: block;
            text-align: left;
            font-size: 14px;
            margin-bottom: 6px;
            color: #558b2f;
        }

        /* INPUT */
        form input {
            width: 100%;
            padding: 10px 14px;
            margin-bottom: 18px;
            border: none;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.6);
            color: #33691e;
            font-size: 15px;
            outline: none;
            transition: 0.3s;
        }

        form input::placeholder {
            color: rgba(85, 139, 47, 0.7);
        }

        form input:focus {
            background: rgba(255, 255, 255, 0.9);
            box-shadow: 0 0 10px rgba(139, 195, 74, 0.6);
        }

        /* TOMBOL */
        form button {
            background: linear-gradient(90deg, #aed581, #fff176);
            border: none;
            color: #33691e;
            font-size: 15px;
            font-weight: 600;
            padding: 10px 0;
            width: 48%;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
        }

        form button:hover {
            background: linear-gradient(90deg, #c5e1a5, #fff59d);
            transform: scale(1.05);
            box-shadow: 0 4px 12px rgba(102, 187, 106, 0.4);
        }

        /* FOOTER DALAM FORM */
        .body-footer {
            margin-top: 20px;
        }

        .body-footer p {
            font-size: 14px;
            color: #33691e;
        }

        .body-footer a {
            color: #689f38;
            font-weight: 600;
            text-decoration: none;
        }

        .body-footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <form action="proses_login.php" method="POST">
        <h2>LOGIN</h2>
        <label for="username">Username</label>
        <input type="text" name="username" placeholder="Masukkan username anda" required>

        <label for="password">Password</label>
        <input type="password" name="password" placeholder="Masukkan password anda" required>

        <div style="display: flex; justify-content: space-between;">
            <button type="submit">Masuk</button>
            <button type="reset">Reset</button>
        </div>

        <div class="body-footer">
            <p>Belum punya akun? <a href="register.php">Daftar disini!</a></p>
        </div>
    </form>

</body>

</html>