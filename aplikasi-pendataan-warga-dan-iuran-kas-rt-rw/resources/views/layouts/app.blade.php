<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="{{ Auth::check() && Auth::user()->dark_mode ? 'dark' : 'light' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>{{ $title ?? __('Pendataan Warga') }}</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bs-body-bg);
            color: var(--bs-body-color);
        }

        [data-bs-theme="light"] body {
            background-color: #f1f5f9;
        }

        [data-bs-theme="light"] .sidebar {
            background: #ffffff;
            border-right: 1px solid #e2e8f0;
        }

        .sidebar {
            width: 260px;
            height: 100vh;
            position: sticky;
            top: 0;
            overflow-y: auto;
            flex-shrink: 0;
            transition: background-color 0.3s ease, border-color 0.3s ease;
        }

        .sidebar .nav-link {
            color: var(--bs-secondary-color);
            font-weight: 500;
            padding: 12px 20px;
            border-radius: 12px;
            margin-bottom: 4px;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: #0284c7;
            background-color: rgba(2, 132, 199, 0.12);
            font-weight: 600;
        }

        .main-content {
            flex: 1;
            padding: 20px 30px 30px; 
            min-width: 0;
        }

        .card-stat {
            border-radius: 16px;
            border: none;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        [data-bs-theme="dark"] .form-bg-input {
            background-color: #1e293b !important;
            border-color: #334155 !important;
            color: #f8fafc !important;
        }
        
        [data-bs-theme="light"] .form-bg-input {
            background-color: #f8fafc;
            border-color: #e2e8f0;
            color: #0f172a;
        }

        /* Responsif Sidebar Mobile */
        @media (max-width: 991.98px) {
            .sidebar {
                position: fixed;
                z-index: 1045;
                left: -260px;
                transition: left 0.3s ease-in-out;
            }
            .sidebar.show {
                left: 0;
            }
            .main-content {
                padding: 15px;
            }
        }
    </style>
    @stack('styles')
</head>

<body>

    <div class="d-flex">
        <!-- Sidebar -->
        <aside class="sidebar p-3 d-flex flex-column justify-content-between" id="sidebarMenu">
            <div>
                <!-- Brand Logo & Mobile Close -->
                <div class="d-flex align-items-center justify-content-between mb-4 px-2">
                    <div class="d-flex align-items-center gap-2">
                        <div class="bg-primary text-white rounded-3 p-2 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                            <i class="bi bi-buildings-fill fs-5"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0">{{ __('Pendataan Warga') }}</h6>
                            <small class="text-muted" style="font-size: 0.7rem;">{{ __('Admin RT/RW Dashboard') }}</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close d-lg-none" id="sidebarCloseBtn" aria-label="Close"></button>
                </div>

                <!-- Menu Navigation -->
                <nav>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                                <i class="bi bi-grid-fill me-2"></i> {{ __('Dashboard') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('warga.*') ? 'active' : '' }}" href="{{ route('warga.index') }}">
                                <i class="bi bi-people-fill me-2"></i> {{ __('Data Warga') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('kartu-keluarga.*') ? 'active' : '' }}" href="{{ route('kartu-keluarga.index') }}">
                                <i class="bi bi-card-heading me-2"></i> {{ __('Kartu Keluarga') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('iuran-kas.*') ? 'active' : '' }}" href="{{ route('iuran-kas.index') }}">
                                <i class="bi bi-wallet2 me-2"></i> {{ __('Iuran Kas') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('pengeluaran-kas.*') ? 'active' : '' }}" href="{{ route('pengeluaran-kas.index') }}">
                                <i class="bi bi-arrow-up-right-square me-2"></i> {{ __('Pengeluaran Kas') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('pengumuman.*') ? 'active' : '' }}" href="{{ route('pengumuman.index') }}">
                                <i class="bi bi-megaphone me-2"></i> {{ __('Pengumuman') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}" href="{{ route('laporan.index') }}">
                                <i class="bi bi-bar-chart-line me-2"></i> {{ __('Laporan') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('pengaturan.*') ? 'active' : '' }}" href="{{ route('pengaturan.index') }}">
                                <i class="bi bi-gear me-2"></i> {{ __('Pengaturan') }}
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>

            <!-- Bottom Menu (Logout) -->
            <div>
                <hr class="text-secondary opacity-25">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn text-danger fw-semibold w-100 text-start px-2 shadow-none border-0">
                        <i class="bi bi-box-arrow-right me-2"></i> {{ __('Logout') }}
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content Area -->
        <main class="main-content">
            <!-- Top Navbar -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <!-- Hamburger Menu Toggle (Mobile) -->
                <button class="btn btn-light border d-lg-none" type="button" id="sidebarToggleBtn">
                    <i class="bi bi-list fs-5"></i>
                </button>

                <!-- Right Header Actions (Notifikasi & Profil) -->
                <div class="d-flex align-items-center gap-3 ms-auto">

                    <!-- 1. Dropdown Lonceng Notifikasi (Dinamis Data Nyata) -->
                    <div class="dropdown">
                        <button class="btn btn-light rounded-circle p-2 position-relative shadow-sm" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="{{ __('Notifikasi') }}">
                            <i class="bi bi-bell text-secondary fs-5"></i>
                            @if(isset($notifUnreadCount) && $notifUnreadCount > 0)
                                <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle">
                                    <span class="visually-hidden">{{ __('Notifikasi Baru') }}</span>
                                </span>
                            @endif
                        </button>

                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2 rounded-3 p-2" style="width: 310px;">
                            <li class="dropdown-header fw-bold border-bottom pb-2 mb-2 d-flex justify-content-between align-items-center">
                                <span>{{ __('Notifikasi') }}</span>
                                @if(isset($notifUnreadCount) && $notifUnreadCount > 0)
                                    <span class="badge bg-primary-subtle text-primary rounded-pill">{{ $notifUnreadCount }} {{ __('Baru') }}</span>
                                @endif
                            </li>
                            
                            <!-- Item 1: Tunggakan Iuran Dinamis -->
                            <li>
                                <a class="dropdown-item p-2 rounded-2 mb-1 d-flex align-items-start gap-2" href="{{ route('iuran-kas.index') }}">
                                    <i class="bi bi-exclamation-circle text-warning fs-6 mt-1"></i>
                                    <div>
                                        <strong class="d-block small">{{ __('Tunggakan Iuran') }}</strong>
                                        <small class="text-muted d-block" style="font-size: 0.75rem;">
                                            @if(isset($notifTunggakanCount) && $notifTunggakanCount > 0)
                                                <strong>{{ $notifTunggakanCount }} KK/Warga</strong> {{ __('belum membayar bulan ini.') }}
                                            @else
                                                {{ __('Semua warga sudah lunas bulan ini.') }}
                                            @endif
                                        </small>
                                    </div>
                                </a>
                            </li>

                            <!-- Item 2: Pemasukan Baru Dinamis -->
                            <li>
                                <a class="dropdown-item p-2 rounded-2 d-flex align-items-start gap-2" href="{{ route('iuran-kas.index') }}">
                                    <i class="bi bi-check-circle text-success fs-6 mt-1"></i>
                                    <div>
                                        <strong class="d-block small">{{ __('Pemasukan Baru') }}</strong>
                                        <small class="text-muted d-block" style="font-size: 0.75rem;">
                                            @if(isset($notifPemasukan) && $notifPemasukan)
                                                Pembayaran {{ $notifPemasukan->jenis_iuran ?? 'Iuran' }} 
                                                @if(isset($notifPemasukan->warga->nama))
                                                    oleh <strong>{{ $notifPemasukan->warga->nama }}</strong>
                                                @endif
                                                sebesar <strong>Rp {{ number_format($notifPemasukan->jumlah, 0, ',', '.') }}</strong>.
                                            @else
                                                {{ __('Belum ada pembayaran iuran terbaru.') }}
                                            @endif
                                        </small>
                                    </div>
                                </a>
                            </li>
                        </ul>
                    </div>

                    <!-- Garis Pembatas Tipis -->
                    <div class="vr h-100 text-secondary opacity-25"></div>

                    <!-- 2. Dropdown Profil Pengurus -->
                    <div class="dropdown">
                        <a href="#" class="d-flex align-items-center gap-2 text-decoration-none dropdown-toggle text-reset" id="pengurusDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <div class="text-end d-none d-sm-block">
                                <div class="fw-bold small leading-tight">{{ Auth::check() ? Auth::user()->name : 'Admin RT/RW' }}</div>
                                <small class="text-muted d-block" style="font-size: 0.75rem;">{{ Auth::check() && Auth::user()->position ? Auth::user()->position : __('Pengurus RT 004 / RW 012') }}</small>
                            </div>
                            
                            @php
                                $userAvatar = Auth::check() ? (Auth::user()->avatar ?? Auth::user()->foto ?? null) : null;
                            @endphp

                            @if($userAvatar)
                                <img src="{{ asset('storage/' . $userAvatar) }}" class="rounded-circle object-fit-cover shadow-sm" style="width: 40px; height: 40px;" alt="Profil">
                            @else
                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold shadow-sm" style="width: 40px; height: 40px; font-size: 0.9rem;">
                                    {{ strtoupper(substr(Auth::check() ? Auth::user()->name : 'A', 0, 1)) }}
                                </div>
                            @endif
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2 rounded-3" aria-labelledby="pengurusDropdown">
                            <li class="px-3 py-2 border-bottom">
                                <span class="d-block fw-semibold small">{{ Auth::check() ? Auth::user()->name : 'Admin RT/RW' }}</span>
                                <small class="text-muted" style="font-size: 0.75rem;">{{ Auth::check() ? Auth::user()->email : 'admin@rtrw.id' }}</small>
                            </li>
                            <li>
                                <a class="dropdown-item small py-2 d-flex align-items-center gap-2 mt-1" href="{{ route('pengaturan.index') }}">
                                    <i class="bi bi-gear text-secondary"></i> {{ __('Pengaturan Profil') }}
                                </a>
                            </li>
                            <li><hr class="dropdown-divider my-1"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item small py-2 text-danger d-flex align-items-center gap-2">
                                        <i class="bi bi-box-arrow-right"></i> {{ __('Keluar') }}
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>

                </div>
            </div>

            <!-- Page Content -->
            @yield('content')
        </main>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Sidebar Mobile Toggle Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebarMenu');
            const toggleBtn = document.getElementById('sidebarToggleBtn');
            const closeBtn = document.getElementById('sidebarCloseBtn');

            if (toggleBtn && sidebar) {
                toggleBtn.addEventListener('click', function() {
                    sidebar.classList.toggle('show');
                });
            }

            if (closeBtn && sidebar) {
                closeBtn.addEventListener('click', function() {
                    sidebar.classList.remove('show');
                });
            }
        });
    </script>

    @stack('scripts')
</body>

</html>