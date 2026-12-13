<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPRESMA - Detail Siswa</title>
    <link rel="icon" type="image/png" href="{{ asset('logo-sekolah.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --brand-blue: #123b91;
            --brand-blue-dark: #0b2d73;
            --page-bg: #f4f7ff;
            --ink: #17233e;
            --muted: #73809a;
        }

        body {
            min-height: 100vh;
            background: var(--page-bg);
            color: var(--ink);
            font-size: 0.875rem;
        }

        .app-shell {
            width: min(100%, 760px);
            min-height: 100vh;
            margin: 0 auto;
            background: #fff;
            box-shadow: 0 0 32px rgba(25, 53, 111, 0.08);
        }

        .topbar {
            background: #fff;
            border-bottom: 1px solid #e8edf6;
        }

        .brand-mark {
            width: 34px;
            height: 34px;
            display: block;
            object-fit: contain;
        }

        .crumb {
            color: var(--muted);
            font-size: 0.75rem;
        }

        .profile-card {
            border: 1px solid #e7ecf5;
            border-radius: 18px;
            box-shadow: 0 5px 18px rgba(19, 48, 105, 0.06);
        }

        .student-avatar {
            width: 82px;
            height: 82px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 4px solid #eaf1ff;
            border-radius: 20px;
            background: linear-gradient(145deg, #dceaff, #f4f8ff);
            color: var(--brand-blue);
            font-size: 2rem;
        }

        .student-name {
            letter-spacing: -0.03em;
        }

        .stat-card {
            border: 1px solid #e8edf6;
            border-radius: 14px;
            background: #fff;
        }

        .stat-icon {
            width: 34px;
            height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: #edf3ff;
            color: var(--brand-blue);
        }

        .section-title {
            font-size: 1rem;
            letter-spacing: -0.02em;
        }

        .achievement-card {
            position: relative;
            overflow: hidden;
            border: 1px solid #e5ebf4;
            border-radius: 15px;
            background: #fff;
            box-shadow: 0 3px 12px rgba(19, 48, 105, 0.045);
        }

        .achievement-card::before {
            position: absolute;
            inset: 0 auto 0 0;
            width: 4px;
            background: var(--accent, #f3a72e);
            content: "";
        }

        .achievement-title {
            color: var(--ink);
            font-size: 0.9rem;
            line-height: 1.35;
        }

        .meta-text {
            color: var(--muted);
            font-size: 0.73rem;
        }

        .pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 8px;
            border-radius: 999px;
            font-size: 0.66rem;
            font-weight: 700;
            line-height: 1;
        }

        .pill-award {
            background: #fff4df;
            color: #a96700;
        }

        .pill-level {
            background: #edf3ff;
            color: #3159a6;
        }

        .btn-brand {
            border-color: var(--brand-blue);
            background: var(--brand-blue);
            color: #fff;
        }

        .btn-brand:hover,
        .btn-brand:focus {
            border-color: var(--brand-blue-dark);
            background: var(--brand-blue-dark);
            color: #fff;
        }

        .btn-outline-brand {
            border-color: #cbd8f2;
            color: var(--brand-blue);
        }

        .btn-outline-brand:hover {
            border-color: var(--brand-blue);
            background: #f0f5ff;
            color: var(--brand-blue-dark);
        }

        .bottom-nav {
            position: sticky;
            z-index: 10;
            bottom: 0;
            display: flex;
            justify-content: space-around;
            padding: 0.6rem 0;
            background: rgba(255, 255, 255, 0.97);
            border-top: 1px solid #e8edf6;
        }

        .bottom-nav a {
            color: #7d899f;
            font-size: 0.65rem;
            text-decoration: none;
        }

        @media (max-width: 575.98px) {
            .app-shell {
                box-shadow: none;
            }

            .page-content {
                padding: 1rem !important;
            }

            .profile-card {
                padding: 1rem !important;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/interactions.css') }}">
</head>
<body>
    <div class="app-shell">
        <header class="topbar sticky-top">
            <div class="container-fluid px-3 px-md-4 py-3 d-flex align-items-center justify-content-between">
                <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none">
                    <img src="{{ asset('logo-sekolah.png') }}" class="brand-mark" alt="Logo SMK Informatika Sumedang">
                    <span class="lh-sm">
                        <strong class="d-block text-dark">SIPRESMA</strong>
                        <small class="text-secondary" style="font-size: .65rem;">PORTAL PRESTASI SISWA</small>
                    </span>
                </a>
                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('profile.show') }}" class="btn btn-sm btn-light border rounded-circle text-primary" aria-label="Profil akun">
                        <i class="fa-solid fa-user"></i>
                    </a>
                    <a href="{{ route('profile.show') }}" class="d-none d-sm-inline text-secondary small text-decoration-none">{{ Auth::user()->name ?? 'Pengguna' }}</a>
                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button class="btn btn-sm btn-outline-secondary rounded-circle" type="submit" aria-label="Keluar">
                            <i class="fa-solid fa-arrow-right-from-bracket"></i>
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <main class="page-content p-3 p-md-4">
            <nav class="crumb mb-3" aria-label="breadcrumb">
                <a href="{{ route('admin.dashboard') }}" class="text-decoration-none text-secondary">Data Siswa</a>
                <i class="fa-solid fa-chevron-right mx-2" style="font-size: .6rem;"></i>
                <span class="fw-semibold text-dark">Detail Siswa</span>
            </nav>

            <section class="profile-card p-4 mb-3" aria-labelledby="student-name">
                <div class="d-flex flex-column align-items-center text-center">
                    <div class="student-avatar mb-2" role="img" aria-label="Foto profil siswa">
                        <i class="fa-solid fa-user"></i>
                    </div>
                    <h1 class="student-name h5 fw-bold mb-1" id="student-name">{{ $student->name }}</h1>
                    <div class="d-flex flex-wrap justify-content-center align-items-center gap-2 mb-3">
                        <span class="text-secondary small">{{ $student->class_name }}</span>
                        <span class="text-secondary" aria-hidden="true">•</span>
                        <span class="badge rounded-pill {{ $student->is_active ? 'text-bg-primary' : 'text-bg-secondary' }}">{{ $student->is_active ? 'Aktif' : 'Tidak Aktif' }}</span>
                        <span class="badge rounded-pill bg-light text-secondary border">NIS: {{ $student->nis }}</span>
                    </div>

                    <div class="d-flex flex-wrap justify-content-center gap-2">
                        <button type="button" onclick="window.print()" class="btn btn-outline-brand btn-sm fw-semibold px-3">
                            <i class="fa-regular fa-id-card me-1"></i> Cetak Profil
                        </button>
                        <a href="{{ route('achievements.create', ['student_id' => $student->id]) }}" class="btn btn-brand btn-sm fw-semibold px-3">
                            <i class="fa-solid fa-plus me-1"></i> Tambah Prestasi
                        </a>
                        <a href="{{ route('students.edit', $student) }}" class="btn btn-outline-brand btn-sm fw-semibold px-3">
                            <i class="fa-regular fa-pen-to-square me-1"></i> Edit Siswa
                        </a>
                    </div>
                </div>
            </section>
            @if (session('status'))<div class="alert alert-success py-2 small">{{ session('status') }}</div>@endif

            <section class="row g-2 mb-4" aria-label="Ringkasan prestasi siswa">
                <div class="col-6">
                    <div class="stat-card p-3 h-100">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="stat-icon"><i class="fa-solid fa-trophy"></i></span>
                            <span class="text-secondary small fw-semibold">Total Prestasi</span>
                        </div>
                        <strong class="fs-4">{{ $student->achievements->count() }}</strong>
                    </div>
                </div>
                <div class="col-6">
                    <div class="stat-card p-3 h-100">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="stat-icon"><i class="fa-solid fa-medal"></i></span>
                            <span class="text-secondary small fw-semibold">Medali &amp; Piagam</span>
                        </div>
                        <strong class="fs-4">{{ $student->achievements->whereNotNull('award')->count() }}</strong>
                    </div>
                </div>
            </section>

            <section id="riwayat-prestasi" aria-labelledby="achievement-heading">
                <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                    <h2 class="section-title fw-bold mb-0" id="achievement-heading">
                        <i class="fa-solid fa-award text-primary me-1"></i> Riwayat Prestasi
                    </h2>
                    <a href="{{ route('achievements.create', ['student_id' => $student->id]) }}" class="btn btn-sm btn-outline-brand rounded-pill"><i class="fa-solid fa-plus me-1"></i> Tambah</a>
                </div>

                <div class="d-flex flex-column gap-2">
                    @forelse ($student->achievements as $achievement)
                    <article class="achievement-card p-3" style="--accent: {{ $achievement->status === 'approved' ? '#198754' : ($achievement->status === 'rejected' ? '#dc3545' : '#eea52b') }};">
                        <div class="d-flex flex-wrap align-items-center gap-1 mb-2">
                            <span class="pill pill-award"><i class="fa-solid fa-medal"></i> {{ $achievement->award ?: ucfirst($achievement->category) }}</span>
                            <span class="pill pill-level">{{ ucfirst($achievement->level) }}</span>
                            <span class="ms-auto small {{ $achievement->status === 'approved' ? 'text-success' : 'text-warning' }}">{{ ucfirst($achievement->status) }}</span>
                        </div>
                        <h3 class="achievement-title fw-bold mb-1">{{ $achievement->title }}</h3>
                        <p class="meta-text mb-2"><i class="fa-solid fa-building-columns me-1"></i> {{ $achievement->organizer ?: 'Penyelenggara tidak dicantumkan' }}</p>
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <span class="meta-text"><i class="fa-regular fa-calendar me-1"></i> {{ $achievement->achieved_at->format('d M Y') }}</span>
                            @if ($achievement->certificate_path)
                                <a href="{{ route('achievements.certificate', $achievement) }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-brand rounded-pill px-2"><i class="fa-regular fa-eye me-1"></i> Lihat Sertifikat</a>
                            @endif
                        </div>
                        @if ($achievement->rejection_reason)<div class="alert alert-danger py-2 px-2 mt-2 mb-0 small">{{ $achievement->rejection_reason }}</div>@endif
                    </article>
                    @empty
                        <div class="text-center text-secondary py-4">Belum ada prestasi tercatat untuk siswa ini.</div>
                    @endforelse
                </div>
            </section>

            <footer class="text-center text-secondary py-4" style="font-size: .7rem;">
                SIPRESMA &middot; Sistem Prestasi dan Penghargaan Siswa
            </footer>
        </main>
        <nav class="bottom-nav d-flex justify-content-around py-2" aria-label="Navigasi utama">
            <a href="{{ route('admin.dashboard') }}" class="d-flex flex-column align-items-center gap-1">
                <i class="fa-solid fa-users"></i><span>Data Siswa</span>
            </a>
            <a href="{{ route('achievements.index') }}" class="d-flex flex-column align-items-center gap-1">
                <i class="fa-solid fa-trophy"></i><span>Prestasi</span>
            </a>
            <a href="{{ route('profile.show') }}" class="d-flex flex-column align-items-center gap-1">
                <i class="fa-solid fa-user"></i><span>Profil</span>
            </a>
        </nav>
    </div>
</body>
</html>
