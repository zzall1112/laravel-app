<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SmartFarm Dashboard')</title>
    <!-- Bootstrap CSS & FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: #ffffff;
            border-right: 1px solid #dee2e6;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 100;
            padding: 1.5rem 1rem;
        }
        .main-content {
            margin-left: 260px;
            background-color: #f8f9fa;
            min-height: 100vh;
        }
        .nav-link {
            color: #495057;
            font-weight: 500;
            margin-bottom: 0.25rem;
            border-radius: 0.375rem;
        }
        .nav-link:hover, .nav-link.active {
            background-color: #d1e7dd;
            color: #0f5132;
        }
    </style>
</head>
<body>

    <div class="d-flex">
        <!-- Memanggil Sidebar Terpisah -->
        @include('layouts.sidebar')

        <!-- Konten Utama -->
        <div class="main-content w-100">
            @yield('content')
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>