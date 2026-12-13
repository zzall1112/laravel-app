<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wedding Gift - Hapid & Febby</title>

    <link rel="stylesheet" href="fonts.css">
    <link rel="stylesheet" href="style2.css">

    <style>
        /* ================= RESET & LAYOUT ================= */
        body {
            margin: 0;
            padding: 0;
            background-color: #333;
            display: flex;
            justify-content: center;
        }

        .mobile-container {
            width: 100%;
            max-width: 480px;
            background-color: #000;
            position: relative;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }

        /* ================= ANIMASI BACKGROUND (4s) ================= */
        .qr-bg-foto {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: url('serasi.jpeg') center/cover no-repeat;
            opacity: 0.4;
            z-index: 1;
            animation: bgZoom 4s infinite alternate ease-in-out;
        }

        @keyframes bgZoom {
            0% { transform: scale(1); }
            100% { transform: scale(1.15); }
        }

        /* ================= SCROLL CONTENT ================= */
        .qr-content-scroll {
            position: relative;
            z-index: 5;
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 110px 20px 60px; 
            box-sizing: border-box;
            text-align: center;
        }

        /* ================= BUNGA LANGIT (BUNGA3) ================= */
        .bunga-langit {
            width: 100%;
            position: absolute;
            top: 0;
            left: 0;
            z-index: 10;
            pointer-events: none;
            /* Rotasi lebih lambat (6s) dan sangat tipis agar tidak brutal */
            animation: ayunTipisBanget 6s infinite ease-in-out;
        }

        /* ================= KEYFRAMES ================= */
        
        /* Khusus Bunga Atas: Super Halus & Lambat */
        @keyframes ayunTipisBanget {
            0%, 100% { transform: translateY(0) rotate(-1.5deg); }
            50% { transform: translateY(-8px) rotate(1.5deg); }
        }

        /* Kelompok Teks/QR: Zoom In */
        @keyframes pulseTeks {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        /* Kelompok Tombol: Zoom Out (Berlawanan) */
        @keyframes pulseTombol {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(0.93); }
        }

        /* Kelompok Mawar: Ayun Standar (4s) */
        @keyframes mawarAyun {
            0%, 100% { transform: translateY(0) rotate(-3deg); }
            50% { transform: translateY(-12px) rotate(3deg); }
        }

        /* ================= ELEMEN KONTEN ================= */
        
        /* MAWAR TENGAH (Paling Atas) */
        .mawar-tengah-hias {
            width: 80px;
            margin: 0 0 10px 0;
            /* Waktu 4s beda dengan bunga langit yang 6s */
            animation: mawarAyun 4s infinite ease-in-out;
        }

        .judul-gift {
            font-family: 'island moment', cursive;
            font-size: 55px;
            color: #c9a650;
            text-shadow: 1px 1px 0 #fff;
            margin-bottom: 5px;
            animation: pulseTeks 3s infinite ease-in-out;
        }

        .teks-deskripsi {
            font-family: 'Lora', serif;
            color: #fff;
            font-size: 14px;
            margin-bottom: 25px;
            line-height: 1.5;
            animation: pulseTeks 3s infinite ease-in-out;
        }

        .qr-image-container img {
            width: 215px;
            border: 4px solid #c9a650;
            border-radius: 15px;
            box-shadow: 0 0 25px rgba(201,166,80,0.4);
            margin-bottom: 15px;
            animation: pulseTeks 3s infinite ease-in-out;
        }

        .info-rekening {
            color: #fff;
            font-family: 'Poppins', sans-serif;
            margin-bottom: 25px;
            animation: pulseTeks 3s infinite ease-in-out;
        }

        /* ================= TOMBOL & MAWAR BAWAH ================= */
        .btn-back {
            background-color: #e3bc83;
            color: black;
            text-decoration: none;
            padding: 12px 55px;
            border-radius: 30px;
            font-family: 'Poppins', sans-serif;
            font-weight: bold;
            display: inline-block;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
            animation: pulseTombol 3s infinite ease-in-out;
            transition: 0.3s;
        }

        .mawar-bawah-wrapper {
            width: 100%;
            display: flex;
            justify-content: space-between;
            padding: 0 40px;
            margin-top: 25px;
            box-sizing: border-box;
        }

        .mawar-samping {
            width: 70px;
            animation: mawarAyun 5s infinite ease-in-out;
        }

    </style>
</head>
<body>

    <div class="mobile-container">
        <div class="qr-bg-foto"></div>
        
        <img src="bunga3.png" class="bunga-langit">

        <div class="qr-content-scroll">
            
            <img src="mawar_tengah.png" class="mawar-tengah-hias">

            <h1 class="judul-gift">Wedding Gift</h1>
            
            <p class="teks-deskripsi">
                Your presence is the greatest gift, but if you wish to give, <br> we thank you for your kindness.
            </p>

            <div class="qr-image-container">
                <img src="QR.png" alt="QR Code">
            </div>

            <div class="info-rekening">
                <p style="font-size: 13px; opacity: 0.9;">DANA: 93600915</p>
                <p style="font-weight: bold; font-size: 19px; color: #e3bc83; margin-top: 3px;">Scott Reeves</p>
            </div>

            <a href="index.php" class="btn-back">Back</a>

            <div class="mawar-bawah-wrapper">
                <img src="mawar_tengah.png" class="mawar-samping" style="animation-delay: -0.8s;">
                <img src="mawar_tengah.png" class="mawar-samping" style="animation-delay: -2.2s;">
            </div>

        </div>
    </div>

</body>
</html>
