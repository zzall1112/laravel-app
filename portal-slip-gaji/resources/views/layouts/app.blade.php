<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Payroll Admin') }}</title>

    <!-- Fonts Google (Inter) -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Scripts (Vite / Default Laravel) -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f6f9;
            color: #334155;
        }

        /* Sidebar Styling */
        .sidebar {
            width: 250px;
            min-height: 100vh;
            background-color: #ffffff;
            border-right: 1px solid #e2e8f0;
            z-index: 100;
        }
        .sidebar .nav-link {
            color: #64748b;
            font-weight: 500;
            border-radius: 0.75rem;
            padding: 0.65rem 1rem;
            margin-bottom: 0.25rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        .sidebar .nav-link:hover {
            color: #0d6efd;
            background-color: #f1f5f9;
        }
        .sidebar .nav-link.active {
            color: #ffffff;
            background-color: #0d6efd;
            font-weight: 600;
        }

        /* Custom Card Base */
        .card-custom {
            border: 1px solid #f1f5f9;
            border-radius: 1rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02), 0 2px 4px -2px rgba(0, 0, 0, 0.02);
            background-color: #ffffff;
        }

        /* Avatar Circle */
        .avatar-circle {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background-color: #e2e8f0;
            color: #475569;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.875rem;
        }

        /* Form Control Base */
        .form-control, .form-select {
            border-radius: 0.5rem;
            padding: 0.6rem 0.8rem;
            border-color: #e2e8f0;
        }
        .form-control:focus, .form-select:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
        }
    </style>

    @yield('style')
</head>
<body>
    <div id="app">
        @auth
            <!-- TAMPILAN ADMIN (SUDAH LOGIN) -->
            <div class="d-flex">
                <!-- SIDEBAR -->
                <aside class="sidebar d-flex flex-column justify-content-between p-3 position-fixed">
                    <div>
                        <div class="mb-4 ps-2 pt-2">
                            <h5 class="fw-bold text-primary mb-0">{{ config('app.name', 'Payroll Admin') }}</h5>
                            <small class="text-muted" style="font-size: 0.75rem;">HR Department</small>
                        </div>

                        <nav class="nav flex-column">
                            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                                <i class="bi bi-grid-fill"></i>
                                <span>Dashboard</span>
                            </a>
                            <a href="{{ route('karyawan.index') }}" class="nav-link {{ request()->routeIs('karyawan.*') ? 'active' : '' }}">
                                <i class="bi bi-people"></i>
                                <span>Data Karyawan</span>
                            </a>
                            <a href="{{ route('slip-gaji.create') }}" class="nav-link {{ request()->routeIs('slip-gaji.*') ? 'active' : '' }}">
                                <i class="bi bi-file-earmark-text"></i>
                                <span>Slip Gaji</span>
                            </a>
                        </nav>
                    </div>

                    <!-- Tombol Logout -->
                    <div class="pt-3 border-top">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="nav-link text-secondary border-0 bg-transparent w-100 text-start">
                                <i class="bi bi-box-arrow-left"></i>
                                <span>Keluar</span>
                            </button>
                        </form>
                    </div>
                </aside>

                <!-- MAIN CONTENT AREA -->
                <main class="flex-grow-1 p-4" style="margin-left: 250px;">
                    <!-- Top Navbar / Header Right Notch -->
                    <div class="d-flex justify-content-end align-items-center mb-4">
                        <div class="d-flex align-items-center gap-3">
                            <button class="btn btn-light rounded-circle p-2 position-relative">
                                <i class="bi bi-bell text-secondary"></i>
                                <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle"></span>
                            </button>
                        </div>
                    </div>

                    <!-- Dynamic Content -->
                    @yield('content')
                </main>
            </div>
        @else
            <!-- TAMPILAN GUEST (LOGIN / REGISTER) -->
            <main class="py-4">
                @yield('content')
            </main>
        @endauth
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @yield('script')
</body>
</html>