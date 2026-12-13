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
                            <img src="{{ asset('storage/' . Auth::user()->avatar_path) }}" class="profile-avatar-image"
                                alt="Foto profil {{ Auth::user()->name }}">
                        @else
                            <i class="fa-solid fa-user"></i>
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
                <form method="POST" action="{{ route('students.import') }}" enctype="multipart/form-data"
                    class="d-flex align-items-center gap-2 flex-wrap">
                    @csrf
                    <label for="student_csv" class="visually-hidden">Pilih berkas CSV siswa</label>
                    <input id="student_csv" name="student_csv" type="file" accept=".csv,text/csv"
                        class="form-control form-control-sm" style="max-width: 220px;" required>
                    <button type="submit" class="btn btn-sm btn-outline-primary"><i
                            class="fa-solid fa-file-import me-1"></i> Impor CSV</button>
                </form>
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