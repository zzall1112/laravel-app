<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPRESMA - Data Siswa</title>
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
            font-size: .875rem;
        }

        .app-shell {
            width: min(100%, 760px);
            min-height: 100vh;
            margin: 0 auto;
            background: #fff;
            box-shadow: 0 0 32px rgba(25, 53, 111, .08);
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

        .profile-avatar-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .page-title {
            font-size: 1.2rem;
            letter-spacing: -.03em;
        }

        .toolbar-card,
        .student-list {
            border: 1px solid #e7ecf5;
            border-radius: 16px;
            box-shadow: 0 4px 14px rgba(19, 48, 105, .045);
        }

        .search-wrap {
            position: relative;
        }

        .search-wrap .form-control {
            padding-left: 2.35rem;
            background: #f6f8fc;
        }

        .search-wrap .search-icon {
            position: absolute;
            top: 50%;
            left: .85rem;
            color: #8793aa;
            transform: translateY(-50%);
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

        .filter-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: .5rem;
        }

        .student-row {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            align-items: center;
            gap: .75rem;
            padding: .9rem 0;
            border-bottom: 1px solid #edf0f6;
        }

        .student-row:last-child {
            border-bottom: 0;
        }

        .student-main {
            display: flex;
            min-width: 0;
            align-items: center;
            gap: .65rem;
        }

        .student-avatar {
            width: 38px;
            height: 38px;
            display: inline-flex;
            flex: 0 0 38px;
            align-items: center;
            justify-content: center;
            border: 2px solid #edf2ff;
            border-radius: 50%;
            background: linear-gradient(145deg, #fce6d8, #e5efff);
            color: var(--brand-blue);
        }

        .student-info {
            min-width: 0;
        }

        .student-name {
            overflow: hidden;
            color: var(--ink);
            font-size: .83rem;
            font-weight: 700;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .student-meta {
            overflow: hidden;
            color: var(--muted);
            font-size: .67rem;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .class-badge,
        .achievement-count {
            display: inline-block;
            padding: .22rem .48rem;
            border-radius: 999px;
            background: #edf2ff;
            color: #34549a;
            font-size: .62rem;
            font-weight: 700;
            white-space: nowrap;
        }

        .achievement-count {
            margin-top: .25rem;
            background: #edf4ff;
        }

        .row-actions {
            display: flex;
            align-items: center;
            gap: .25rem;
        }

        .icon-button {
            width: 30px;
            height: 30px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
        }

        .pagination .page-link {
            border-color: #e5eaf3;
            color: var(--brand-blue);
            font-size: .75rem;
        }

        .pagination .active .page-link {
            border-color: var(--brand-blue);
            background: var(--brand-blue);
        }

        .bottom-nav {
            position: sticky;
            z-index: 10;
            bottom: 0;
            background: rgba(255, 255, 255, 0.97);
            border-top: 1px solid #e8edf6;
        }

        .bottom-nav a {
            color: #7d899f;
            font-size: .65rem;
            text-decoration: none;
        }

        .bottom-nav a.active {
            color: var(--brand-blue);
            font-weight: 700;
        }

        @media (max-width:575.98px) {
            .app-shell {
                box-shadow: none;
            }

            .page-content {
                padding: 1rem !important;
            }

            .student-row {
                gap: .4rem;
            }

            .student-avatar {
                width: 34px;
                height: 34px;
                flex-basis: 34px;
            }

            .class-badge {
                padding: .2rem .4rem;
                font-size: .58rem;
            }
        }

        @media print {

            .topbar,
            .bottom-nav,
            .toolbar-card,
            .row-actions,
            .pagination,
            .no-print {
                display: none !important;
            }

            body,
            .app-shell {
                background: #fff;
                box-shadow: none;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/interactions.css') }}">
</head>

<body>
    <div class="app-shell">
        <header class="topbar sticky-top">
            <div class="container-fluid px-3 px-md-4 py-2 d-flex align-items-center justify-content-between">
                <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none">
                    <img src="{{ asset('logo-sekolah.png') }}" class="brand-mark" alt="Logo SMK Informatika Sumedang">
                    <span class="lh-sm"><strong class="d-block text-dark">SIPRESMA</strong><small class="text-secondary"
                            style="font-size:.65rem;">Data Siswa</small></span>
                </a>
                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('profile.show') }}"
                        class="btn btn-sm btn-light border rounded-circle text-primary p-0 overflow-hidden d-inline-flex align-items-center justify-content-center"
                        style="width: 38px; height: 38px;" aria-label="Profil akun">
                        @if (Auth::user()->avatar_path)
                            <img src="{{ asset(ltrim(Auth::user()->avatar_path, '/')) }}" class="profile-avatar-image"
                                alt="Foto profil {{ Auth::user()->name }}"
                                onerror="this.onerror=null;this.src='{{ asset('images/default-avatar.png') }}';">
                        @else
                            <img src="{{ asset('images/default-avatar.png') }}" class="profile-avatar-image"
                                alt="Foto profil {{ Auth::user()->name }}"
                                onerror="this.style.display='none';this.nextElementSibling.style.display='inline';">
                            <i class="fa-solid fa-user" style="display:none;"></i>
                        @endif
                    </a>
                    <span class="d-none d-sm-inline text-secondary small">{{ Auth::user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST" class="m-0">@csrf<button
                            class="btn btn-sm btn-outline-secondary rounded-circle" type="submit" aria-label="Keluar"><i
                                class="fa-solid fa-arrow-right-from-bracket"></i></button></form>
                </div>
            </div>
        </header>

        <main class="page-content p-3 p-md-4">
            @if (session('status'))
            <div class="alert alert-success py-2 small">{{ session('status') }}</div>@endif
            @error('student_csv')<div class="alert alert-danger py-2 small">{{ $message }}</div>@enderror
            <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                <div>
                    <h1 class="page-title fw-bold mb-1"><i class="fa-solid fa-users text-primary me-1"></i> Data Siswa
                    </h1>
                    <p class="text-secondary small mb-0">Pengelolaan data dan rekam jejak prestasi siswa</p>
                </div>
                <a href="{{ route('students.create') }}" class="btn btn-brand btn-sm fw-semibold text-nowrap"><i
                        class="fa-solid fa-plus me-1"></i> Tambah Siswa</a>
            </div>

            <div class="d-flex gap-2 mb-3 no-print">

                <a href="{{ route('students.export') }}" class="btn btn-sm btn-outline-primary"><i
                        class="fa-solid fa-file-export me-1"></i> Ekspor CSV</a>
                <button class="btn btn-sm btn-outline-secondary" type="button" onclick="window.print()"><i
                        class="fa-solid fa-print me-1"></i> Cetak</button>
            </div>

            <section class="toolbar-card p-3 mb-3 no-print" aria-label="Pencarian dan filter siswa">
                <form method="GET" action="{{ route('admin.dashboard') }}">
                    <label for="student-search" class="visually-hidden">Cari siswa</label>
                    <div class="search-wrap mb-2"><i class="fa-solid fa-magnifying-glass search-icon"></i><input
                            type="search" id="student-search" name="search" value="{{ request('search') }}"
                            class="form-control form-control-sm border-0"
                            placeholder="Cari NIS, NISN, atau Nama Siswa..." autocomplete="off"></div>
                    <div class="filter-row">
                        <label for="class-filter" class="visually-hidden">Filter kelas</label>
                        <select id="class-filter" name="class" class="form-select form-select-sm bg-light border-0">
                            <option value="">Semua Kelas</option>
                            @foreach (['X', 'XI', 'XII'] as $grade)
                                <option value="{{ $grade }}" @selected(request('class') === $grade)>Kelas {{ $grade }}
                            </option>@endforeach
                        </select>
                        <label for="status-filter" class="visually-hidden">Filter status</label>
                        <select id="status-filter" name="status" class="form-select form-select-sm bg-light border-0">
                            <option value="">Semua Status</option>
                            <option value="active" @selected(request('status') === 'active')>Aktif</option>
                            <option value="inactive" @selected(request('status') === 'inactive')>Tidak Aktif</option>
                        </select>
                    </div>
                    <div class="d-flex gap-2 mt-2"><button class="btn btn-sm btn-brand" type="submit"><i
                                class="fa-solid fa-filter me-1"></i> Terapkan Filter</button><a
                            href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-light border">Reset</a></div>
                </form>
            </section>

            <section class="student-list px-3 mb-3" aria-label="Daftar siswa">
                @forelse ($students as $student)
                    <div class="student-row">
                        <div class="student-main">
                            <span class="student-avatar"><i class="fa-solid fa-user"></i></span>
                            <div class="student-info">
                                <div class="d-flex align-items-center gap-2"><a
                                        href="{{ route('students.show', $student) }}"
                                        class="student-name text-decoration-none">{{ $student->name }}</a><span
                                        class="badge rounded-pill {{ $student->is_active ? 'text-bg-primary' : 'text-bg-secondary' }}"
                                        style="font-size:.57rem;">{{ $student->is_active ? 'Aktif' : 'Tidak Aktif' }}</span>
                                </div>
                                <div class="student-meta">NIS: {{ $student->nis }} &middot; NISN:
                                    {{ $student->nisn ?: '—' }}</div>
                                <span class="achievement-count">{{ $student->achievements_count }} Prestasi</span>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="class-badge">{{ $student->class_name }}</span>
                            <div class="row-actions">
                                <a href="{{ route('students.show', $student) }}"
                                    class="btn btn-sm btn-outline-primary icon-button"
                                    aria-label="Lihat {{ $student->name }}"><i class="fa-regular fa-eye"></i></a>
                                <a href="{{ route('students.edit', $student) }}"
                                    class="btn btn-sm btn-outline-secondary icon-button"
                                    aria-label="Edit {{ $student->name }}"><i class="fa-regular fa-pen-to-square"></i></a>
                                <form method="POST" action="{{ route('students.destroy', $student) }}"
                                    onsubmit="return confirm('Hapus siswa ini beserta semua prestasinya?')">@csrf
                                    @method('DELETE')<button type="submit" class="btn btn-sm btn-outline-danger icon-button"
                                        aria-label="Hapus {{ $student->name }}"><i
                                            class="fa-regular fa-trash-can"></i></button></form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-secondary py-4"><i class="fa-solid fa-user-slash fs-3 mb-2"></i>
                        <p class="mb-0">Belum ada data siswa yang cocok. Tambahkan siswa untuk memulai.</p>
                    </div>
                @endforelse
            </section>
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
                <small class="text-secondary">Menampilkan
                    {{ $students->firstItem() ?? 0 }}–{{ $students->lastItem() ?? 0 }} dari {{ $students->total() }}
                    siswa</small>
                {{ $students->links() }}
            </div>
        </main>
        <nav class="bottom-nav d-flex justify-content-around py-2" aria-label="Navigasi utama">
            <a href="{{ route('admin.dashboard') }}" class="active d-flex flex-column align-items-center gap-1"
                aria-current="page"><i class="fa-solid fa-users"></i><span>Data Siswa</span></a>
            <a href="{{ route('achievements.index') }}" class="d-flex flex-column align-items-center gap-1"><i
                    class="fa-solid fa-trophy"></i><span>Prestasi</span></a>
            <a href="{{ route('profile.show') }}" class="d-flex flex-column align-items-center gap-1"><i
                    class="fa-solid fa-user"></i><span>Profil</span></a>
        </nav>
    </div>
</body>

</html>
```[cite: 10, 11]

---

### 2. Kode Lengkap `achievements.blade.php` (Laporan Prestasi)

```blade
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPRESMA - Laporan Prestasi</title>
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

        .profile-avatar-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .page-title {
            font-size: 1.2rem;
            letter-spacing: -0.03em;
        }

        .intro-text,
        .meta-text {
            color: var(--muted);
            font-size: 0.7rem;
        }

        .toolbar-card,
        .stat-card,
        .achievement-card {
            border: 1px solid #e7ecf5;
            border-radius: 15px;
            background: #fff;
            box-shadow: 0 4px 14px rgba(19, 48, 105, 0.045);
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

        .metric-icon {
            width: 30px;
            height: 30px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: #edf3ff;
            color: var(--brand-blue);
            font-size: 0.8rem;
        }

        .metric-label {
            color: var(--muted);
            font-size: 0.66rem;
        }

        .metric-value {
            font-size: 1.1rem;
            font-weight: 800;
            line-height: 1.1;
        }

        .toolbar-search {
            position: relative;
        }

        .toolbar-search .form-control {
            padding-left: 2.2rem;
            background: #f6f8fc;
        }

        .toolbar-search i {
            position: absolute;
            top: 50%;
            left: 0.8rem;
            color: #8793aa;
            transform: translateY(-50%);
        }

        .status-tabs {
            display: flex;
            gap: 0.4rem;
            overflow-x: auto;
            padding-bottom: 0.35rem;
        }

        .status-tab {
            flex: 0 0 auto;
            padding: 0.4rem 0.6rem;
            border: 1px solid #e5eaf3;
            border-radius: 999px;
            background: #fff;
            color: #53617a;
            font-size: 0.68rem;
            font-weight: 700;
        }

        .status-tab.active {
            border-color: var(--brand-blue);
            background: var(--brand-blue);
            color: #fff;
        }

        .achievement-card {
            position: relative;
            overflow: hidden;
            padding: 0.8rem;
            box-shadow: 0 3px 10px rgba(19, 48, 105, 0.04);
        }

        .achievement-card[hidden] {
            display: none !important;
        }

        .achievement-card::before {
            position: absolute;
            inset: 0 auto 0 0;
            width: 4px;
            background: var(--accent, #3159a6);
            content: "";
        }

        .student-name {
            color: var(--ink);
            font-size: 0.8rem;
            font-weight: 750;
        }

        .achievement-title {
            color: var(--ink);
            font-size: 0.78rem;
            font-weight: 700;
            line-height: 1.35;
        }

        .pill {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 7px;
            border-radius: 999px;
            font-size: 0.6rem;
            font-weight: 700;
            line-height: 1;
        }

        .pill-level {
            background: #edf3ff;
            color: #3159a6;
        }

        .pill-award {
            background: #fff4df;
            color: #a96700;
        }

        .pill-success {
            background: #e7f7ee;
            color: #198754;
        }

        .pill-pending {
            background: #fff4df;
            color: #a96700;
        }

        .pill-rejected {
            background: #fff0f0;
            color: #c43b43;
        }

        .certificate-preview {
            padding: 0.45rem 0.55rem;
            border-radius: 8px;
            background: #edf3ff;
            color: #3159a6;
            font-size: 0.65rem;
        }

        .empty-state {
            display: none;
            padding: 2rem 1rem;
            color: var(--muted);
            text-align: center;
        }

        .bottom-nav {
            position: sticky;
            z-index: 10;
            bottom: 0;
            background: rgba(255, 255, 255, 0.97);
            border-top: 1px solid #e8edf6;
        }

        .bottom-nav a {
            color: #7d899f;
            font-size: 0.65rem;
            text-decoration: none;
        }

        .bottom-nav a.active {
            color: var(--brand-blue);
            font-weight: 700;
        }

        @media (max-width: 575.98px) {
            .app-shell {
                box-shadow: none;
            }

            .page-content {
                padding: 1rem !important;
            }
        }

        @media print {
            .topbar,
            .bottom-nav,
            .no-print,
            .review-form,
            .achievement-actions {
                display: none !important;
            }

            body,
            .app-shell {
                background: #fff;
                box-shadow: none;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/interactions.css') }}">
</head>
<body>
    <div class="app-shell">
        <header class="topbar sticky-top">
            <div class="container-fluid px-3 px-md-4 py-2 d-flex align-items-center justify-content-between">
                <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none">
                    <img src="{{ asset('logo-sekolah.png') }}" class="brand-mark" alt="Logo SMK Informatika Sumedang">
                    <span class="lh-sm">
                        <strong class="d-block text-dark">SIPRESMA</strong>
                        <small class="text-secondary" style="font-size: .65rem;">Laporan Prestasi</small>
                    </span>
                </a>
                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('profile.show') }}"
                        class="btn btn-sm btn-light border rounded-circle text-primary p-0 overflow-hidden d-inline-flex align-items-center justify-content-center"
                        style="width: 38px; height: 38px;" aria-label="Profil akun">
                        @if (Auth::user()->avatar_path)
                            <img src="{{ asset(ltrim(Auth::user()->avatar_path, '/')) }}" class="profile-avatar-image"
                                alt="Foto profil {{ Auth::user()->name }}"
                                onerror="this.onerror=null;this.src='{{ asset('images/default-avatar.png') }}';">
                        @else
                            <img src="{{ asset('images/default-avatar.png') }}" class="profile-avatar-image"
                                alt="Foto profil {{ Auth::user()->name }}"
                                onerror="this.style.display='none';this.nextElementSibling.style.display='inline';">
                            <i class="fa-solid fa-user" style="display:none;"></i>
                        @endif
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
            <div class="d-flex align-items-start justify-content-between gap-2 mb-3">
                <div>
                    <div class="text-primary fw-bold mb-1" style="font-size: .68rem;">
                        <i class="fa-solid fa-trophy me-1"></i> MODUL MANAJEMEN PRESTASI
                    </div>
                    <h1 class="page-title fw-bold mb-1">Laporan Prestasi</h1>
                    <p class="intro-text mb-0">Kelola data pencapaian siswa, validasi sertifikat, dan penerbitan rekap resmi secara terintegrasi.</p>
                </div>
            </div>

            @if (session('status'))<div class="alert alert-success py-2 small">{{ session('status') }}</div>@endif
            <div class="d-flex flex-wrap gap-2 mb-3">
                <a href="{{ route('achievements.create') }}" class="btn btn-brand btn-sm fw-semibold">
                    <i class="fa-solid fa-plus me-1"></i> Buat Laporan Baru
                </a>
                <button type="button" class="btn btn-outline-brand btn-sm fw-semibold" onclick="window.print()">
                    <i class="fa-solid fa-print me-1"></i> Cetak Formal
                </button>
                <a href="{{ route('achievements.export', request()->query()) }}" class="btn btn-outline-brand btn-sm" aria-label="Ekspor" title="Ekspor CSV">
                    <i class="fa-solid fa-file-arrow-down"></i>
                </a>
            </div>

            <section class="row row-cols-2 g-2 mb-3" aria-label="Ringkasan laporan prestasi">
                <div class="col">
                    <div class="stat-card p-2 h-100">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="metric-icon text-warning"><i class="fa-solid fa-hourglass-half"></i></span>
                            <span class="metric-label fw-semibold">Menunggu</span>
                        </div>
                        <strong class="metric-value">{{ $counts['pending'] ?? 0 }}</strong>
                    </div>
                </div>
                <div class="col">
                    <div class="stat-card p-2 h-100">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="metric-icon text-success"><i class="fa-solid fa-circle-check"></i></span>
                            <span class="metric-label fw-semibold">Disetujui</span>
                        </div>
                        <strong class="metric-value">{{ $counts['approved'] ?? 0 }}</strong>
                    </div>
                </div>
                <div class="col">
                    <div class="stat-card p-2 h-100">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="metric-icon"><i class="fa-solid fa-rotate"></i></span>
                            <span class="metric-label fw-semibold">Perlu Revisi</span>
                        </div>
                        <strong class="metric-value">{{ $counts['revision'] ?? 0 }}</strong>
                    </div>
                </div>
                <div class="col">
                    <div class="stat-card p-2 h-100">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="metric-icon text-danger"><i class="fa-solid fa-circle-xmark"></i></span>
                            <span class="metric-label fw-semibold">Ditolak</span>
                        </div>
                        <strong class="metric-value">{{ $counts['rejected'] ?? 0 }}</strong>
                    </div>
                </div>
            </section>

            <section class="toolbar-card p-3 mb-3 no-print" aria-label="Pencarian dan filter laporan prestasi">
                <form method="GET" action="{{ route('achievements.index') }}">
                    <label for="achievement-search" class="visually-hidden">Cari nama siswa atau prestasi</label>
                    <div class="toolbar-search mb-2">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="search" id="achievement-search" name="search" value="{{ request('search') }}" class="form-control form-control-sm border-0" placeholder="Cari nama siswa, NISN, atau nama kejuaraan..." autocomplete="off">
                    </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label for="status-filter" class="visually-hidden">Filter status</label>
                        <select id="status-filter" name="status" class="form-select form-select-sm bg-light border-0">
                            <option value="">Semua Status</option>
                            <option value="pending" @selected(request('status') === 'pending')>Menunggu Verifikasi</option>
                            <option value="approved" @selected(request('status') === 'approved')>Disetujui</option>
                            <option value="revision" @selected(request('status') === 'revision')>Perlu Revisi</option>
                            <option value="rejected" @selected(request('status') === 'rejected')>Ditolak</option>
                        </select>
                    </div>
                    <div class="col-6">
                        <label for="category-filter" class="visually-hidden">Filter kategori</label>
                        <select id="category-filter" name="category" class="form-select form-select-sm bg-light border-0">
                            <option value="">Semua Kategori</option>
                            @foreach (\App\Models\Achievement::CATEGORIES as $category)
                                <option value="{{ $category }}" @selected(request('category') === $category)>{{ ucfirst($category) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <label for="level-filter" class="visually-hidden">Filter tingkat</label>
                        <select id="level-filter" name="level" class="form-select form-select-sm bg-light border-0">
                            <option value="">Semua Tingkat</option>
                            @foreach (\App\Models\Achievement::LEVELS as $level)
                                <option value="{{ $level }}" @selected(request('level') === $level)>{{ ucfirst($level) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                    <div class="d-flex gap-2 mt-2">
                        <button class="btn btn-sm btn-brand" type="submit"><i class="fa-solid fa-filter me-1"></i> Terapkan</button>
                        <a href="{{ route('achievements.index') }}" class="btn btn-sm btn-light border">Reset</a>
                    </div>
                </form>
            </section>

            <div class="status-tabs mb-2 no-print" role="group" aria-label="Pilih status laporan">
                <a href="{{ route('achievements.index', request()->except('status', 'page')) }}" class="status-tab {{ !request('status') ? 'active' : '' }}">Semua</a>
                @foreach (['pending' => 'Menunggu', 'approved' => 'Disetujui', 'revision' => 'Perlu Revisi', 'rejected' => 'Ditolak'] as $statusValue => $statusLabel)
                    <a href="{{ route('achievements.index', array_merge(request()->except('page'), ['status' => $statusValue])) }}" class="status-tab {{ request('status') === $statusValue ? 'active' : '' }}">{{ $statusLabel }}</a>
                @endforeach
            </div>

            <section class="d-flex flex-column gap-2 mb-3" id="achievement-list" aria-label="Daftar laporan prestasi">
                @forelse ($achievements as $achievement)
                    @php
                        $statusLabels = ['pending' => 'Menunggu Verifikasi', 'approved' => 'Disetujui', 'revision' => 'Perlu Revisi', 'rejected' => 'Ditolak'];
                        $statusClasses = ['pending' => 'pill-pending', 'approved' => 'pill-success', 'revision' => 'pill-level', 'rejected' => 'pill-rejected'];
                        $statusIcons = ['pending' => 'fa-hourglass-half', 'approved' => 'fa-circle-check', 'revision' => 'fa-rotate', 'rejected' => 'fa-circle-xmark'];
                    @endphp
                    <article class="achievement-card" style="--accent: {{ $achievement->status === 'approved' ? '#198754' : ($achievement->status === 'rejected' ? '#dc3545' : '#e8a12b') }};">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                            <a href="{{ route('students.show', $achievement->student) }}" class="student-name text-truncate text-decoration-none">{{ $achievement->student->name }}</a>
                            <span class="pill {{ $statusClasses[$achievement->status] ?? 'pill-level' }} text-nowrap"><i class="fa-solid {{ $statusIcons[$achievement->status] ?? 'fa-circle-info' }}"></i> {{ $statusLabels[$achievement->status] ?? ucfirst($achievement->status) }}</span>
                        </div>
                        <div class="meta-text mb-2">NIS: {{ $achievement->student->nis }} &middot; NISN: {{ $achievement->student->nisn ?: '—' }} &middot; Kelas {{ $achievement->student->class_name }}</div>
                        <div class="certificate-preview d-flex align-items-start gap-2 mb-2">
                            <i class="fa-solid fa-award mt-1"></i>
                            <div class="flex-grow-1">
                                <div class="fw-bold">{{ $achievement->award ? $achievement->award.' — ' : '' }}{{ $achievement->title }}</div>
                                <div class="meta-text">{{ ucfirst($achievement->category) }} &middot; Tingkat {{ ucfirst($achievement->level) }} &middot; {{ $achievement->achieved_at->format('d M Y') }}</div>
                                @if ($achievement->organizer)<div class="meta-text">{{ $achievement->organizer }}</div>@endif
                            </div>
                            @if ($achievement->certificate_path)
                                    <a href="{{ route('achievements.certificate', $achievement) }}" target="_blank" rel="noopener" class="text-primary" title="Lihat sertifikat" aria-label="Lihat sertifikat"><i class="fa-regular fa-eye mt-1"></i></a>
                            @endif
                        </div>
                        @if ($achievement->rejection_reason)<div class="alert alert-danger py-2 px-2 mb-2 small"><strong>Catatan:</strong> {{ $achievement->rejection_reason }}</div>@endif
                        @if ($achievement->notes)<p class="meta-text mb-2">{{ $achievement->notes }}</p>@endif
                        @if ($achievement->review_notes)<p class="meta-text mb-2"><strong>Catatan verifikator:</strong> {{ $achievement->review_notes }}</p>@endif
                        @if ($achievement->status === 'pending')
                            <form method="POST" action="{{ route('achievements.review', $achievement) }}" class="review-form">
                                @csrf
                                @method('PATCH')
                                <div class="row g-2">
                                    <div class="col-sm-5">
                                        <label class="visually-hidden" for="review-status-{{ $achievement->id }}">Status review</label>
                                        <select id="review-status-{{ $achievement->id }}" name="status" class="form-select form-select-sm review-status" required>
                                            <option value="approved">Setujui</option>
                                            <option value="revision">Minta Revisi</option>
                                            <option value="rejected">Tolak</option>
                                        </select>
                                    </div>
                                    <div class="col-sm-7">
                                        <input name="rejection_reason" class="form-control form-control-sm review-reason" placeholder="Alasan revisi/penolakan (wajib bila dipilih)">
                                    </div>
                                    <div class="col-12">
                                        <textarea name="review_notes" rows="2" class="form-control form-control-sm" placeholder="Catatan verifikasi (opsional)"></textarea>
                                    </div>
                                    <div class="col-12"><button type="submit" class="btn btn-brand btn-sm w-100 fw-semibold"><i class="fa-solid fa-check me-1"></i> Simpan Verifikasi</button></div>
                                </div>
                            </form>
                        @endif
                        <div class="d-flex gap-2 mt-2 achievement-actions">
                            <a href="{{ route('achievements.edit', $achievement) }}" class="btn btn-sm btn-outline-secondary"><i class="fa-regular fa-pen-to-square me-1"></i> Edit</a>
                            <form method="POST" action="{{ route('achievements.destroy', $achievement) }}" onsubmit="return confirm('Hapus laporan prestasi ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" type="submit"><i class="fa-regular fa-trash-can me-1"></i> Hapus</button></form>
                        </div>
                    </article>
                @empty
                    <div class="text-center text-secondary py-4"><i class="fa-solid fa-trophy fs-3 mb-2"></i><p class="mb-0">Belum ada laporan prestasi yang cocok.</p></div>
                @endforelse
            </section>
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
                <small class="meta-text">Menampilkan {{ $achievements->firstItem() ?? 0 }}–{{ $achievements->lastItem() ?? 0 }} dari {{ $achievements->total() }} laporan</small>
                {{ $achievements->links() }}
            </div>
        </main>

        <nav class="bottom-nav d-flex justify-content-around py-2" aria-label="Navigasi utama">
            <a href="{{ route('admin.dashboard') }}" class="d-flex flex-column align-items-center gap-1">
                <i class="fa-solid fa-users"></i><span>Data Siswa</span>
            </a>
            <a href="{{ route('achievements.index') }}" class="active d-flex flex-column align-items-center gap-1" aria-current="page">
                <i class="fa-solid fa-trophy"></i><span>Prestasi</span>
            </a>
            <a href="{{ route('profile.show') }}" class="d-flex flex-column align-items-center gap-1">
                <i class="fa-solid fa-user"></i><span>Profil</span>
            </a>
        </nav>
    </div>

    <script>
        document.querySelectorAll('.review-form').forEach((form) => {
            const status = form.querySelector('.review-status');
            const reason = form.querySelector('.review-reason');
            const updateReasonRequirement = () => {
                reason.required = ['revision', 'rejected'].includes(status.value);
            };
            status.addEventListener('change', updateReasonRequirement);
            updateReasonRequirement();
        });
    </script>
</body>
</html>
