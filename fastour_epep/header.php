<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fastour Epep - Turnamen & Fast Match Free Fire</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #0b0e14;
            color: #ffffff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .navbar-custom {
            background-color: #121620;
            border-bottom: 2px solid #ff6600;
        }
        .btn-fire {
            background: linear-gradient(135deg, #ff6600, #ff0000);
            color: #ffffff;
            border: none;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-shadow: 0 1px 2px rgba(0,0,0,0.5);
        }
        .btn-fire:hover {
            background: linear-gradient(135deg, #ff771a, #e60000);
            color: #ffffff;
            box-shadow: 0 0 10px rgba(255, 102, 0, 0.5);
        }
        .card-custom {
            background-color: #161b26;
            border: 1px solid #2e3748;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.4);
        }
        .text-fire {
            color: #ff7700 !important;
            text-shadow: 0 0 8px rgba(255, 102, 0, 0.3);
        }
        .text-subtle-light {
            color: #e2e8f0 !important;
        }
        .text-bright-yellow {
            color: #ffdd00 !important;
        }
        .text-bright-cyan {
            color: #00e5ff !important;
        }
        .text-bright-green {
            color: #00ff88 !important;
        }
        .form-control-custom, .form-select-custom {
            background-color: #0d1117 !important;
            color: #ffffff !important;
            border: 1px solid #3b475c !important;
            font-weight: 500;
        }
        .form-control-custom:focus, .form-select-custom:focus {
            border-color: #ff6600 !important;
            box-shadow: 0 0 8px rgba(255, 102, 0, 0.5) !important;
        }
        .form-control-custom::placeholder {
            color: #94a3b8 !important;
        }
        .badge-open { 
            background-color: #10b981 !important; 
            color: #ffffff !important; 
            font-weight: bold;
        }
        .badge-full { 
            background-color: #ef4444 !important; 
            color: #ffffff !important; 
            font-weight: bold;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-custom py-3">
    <div class="container">
        <a class="navbar-brand fw-bold fs-3 text-fire" href="index.php">
            <i class="fa-solid fa-fire me-2"></i>FASTOUR EPEP
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto fw-bold">
                <li class="nav-item"><a class="nav-link text-white me-2" href="index.php"><i class="fa-solid fa-gamepad text-fire me-1"></i> Daftar Fastour</a></li>
                <li class="nav-item"><a class="nav-link text-white me-2" href="kalkulator.php"><i class="fa-solid fa-calculator text-fire me-1"></i> Hitung Poin FF</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="buat_fastour.php"><i class="fa-solid fa-plus-circle text-fire me-1"></i> Buat Fastour</a></li>
            </ul>
        </div>
    </div>
</nav>
<div class="container my-4">