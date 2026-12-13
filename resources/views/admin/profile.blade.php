<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPRESMA - Profil Akun</title>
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

        .profile-card,
        .info-card {
            border: 1px solid #e7ecf5;
            border-radius: 17px;
            background: #fff;
            box-shadow: 0 4px 14px rgba(19, 48, 105, 0.045);
        }

        .avatar {
            position: relative;
            width: 88px;
            height: 88px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 4px solid #eaf1ff;
            border-radius: 50%;
            background: linear-gradient(145deg, #cfe0ff, #f6e7db);
            color: var(--brand-blue);
            font-size: 2rem;
            font-weight: 800;
        }

        .avatar-edit {
            position: absolute;
            right: -3px;
            bottom: -2px;
            width: 28px;
            height: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #fff;
            border-radius: 50%;
            background: var(--brand-blue);
            color: #fff;
            font-size: 0.7rem;
        }

        .avatar-image {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
        }

        .role-pill {
            padding: 0.3rem 0.65rem;
            border-radius: 999px;
            background: #edf3ff;
            color: var(--brand-blue);
            font-size: 0.68rem;
            font-weight: 700;
        }

        .active-pill {
            padding: 0.3rem 0.65rem;
            border-radius: 999px;
            background: #e7f7ee;
            color: #198754;
            font-size: 0.68rem;
            font-weight: 700;
        }

        .summary-tile {
            min-width: 0;
            padding: 0.65rem 0.35rem;
            border: 1px solid #e7ecf5;
            border-radius: 12px;
            text-align: center;
        }

        .summary-icon {
            display: block;
            margin-bottom: 0.35rem;
            color: var(--brand-blue);
        }

        .summary-label {
            display: block;
            color: var(--muted);
            font-size: 0.62rem;
            line-height: 1.2;
        }

        .summary-value {
            display: block;
            margin-top: 0.15rem;
            color: var(--ink);
            font-size: 0.8rem;
            font-weight: 750;
            overflow-wrap: anywhere;
        }

        .info-card {
            overflow: hidden;
        }

        .info-card summary {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            padding: 0.9rem 1rem;
            cursor: pointer;
            font-weight: 700;
            list-style: none;
        }

        .info-card summary::-webkit-details-marker {
            display: none;
        }

        .info-card summary::after {
            margin-left: auto;
            color: var(--muted);
            content: "\f078";
            font-family: "Font Awesome 6 Free";
            font-size: 0.7rem;
            font-weight: 900;
            transition: transform 0.2s ease;
        }

        .info-card[open] summary::after {
            transform: rotate(180deg);
        }

        .panel-icon {
            width: 30px;
            height: 30px;
            display: inline-flex;
            flex: 0 0 30px;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            background: #edf3ff;
            color: var(--brand-blue);
            font-size: 0.75rem;
        }

        .panel-content {
            padding: 0 1rem 1rem;
            border-top: 1px solid #edf0f6;
        }

        .field-label {
            color: #46536d;
            font-size: 0.72rem;
            font-weight: 700;
        }

        .field-help {
            color: var(--muted);
            font-size: 0.68rem;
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
                        <small class="text-secondary" style="font-size: .65rem;">Profil Akun</small>
                    </span>
                </a>
                <a href="{{ route('profile.show') }}" class="btn btn-sm btn-light border rounded-circle text-primary"
                    aria-label="Profil saya">
                    <i class="fa-solid fa-user"></i>
                </a>
            </div>
        </header>

        <main class="page-content p-3 p-md-4">
            <div class="small text-secondary mb-2">
                <a href="{{ route('admin.dashboard') }}" class="text-decoration-none text-secondary">Dashboard</a>
                <i class="fa-solid fa-chevron-right mx-1" style="font-size: .55rem;"></i>
                <span class="fw-semibold text-dark">Detail Profil</span>
            </div>

            @if (session('status'))
                <div class="alert alert-success py-2 small" role="status">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger py-2 small" role="alert">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <section class="profile-card p-3 p-md-4 mb-3 text-center">
                <form method="POST" action="{{ route('profile.avatar.update') }}" enctype="multipart/form-data"
                    class="mx-auto mb-2 d-flex justify-content-center">
                    @csrf
                    @method('PUT')
                    <label for="avatar" class="avatar mb-0" role="button" aria-label="Unggah foto profil">
                        @if ($user->avatar_path)
                            <img src="{{ asset(ltrim($user->avatar_path, '/')) }}" class="avatar-image"
                                alt="Foto profil {{ $user->name }}"
                                onerror="this.onerror=null;this.src='{{ asset('images/default-avatar.png') }}';">
                        @else
                            <img src="{{ asset('images/default-avatar.png') }}" class="avatar-image"
                                alt="Foto profil {{ $user->name }}"
                                onerror="this.style.display='none';this.nextElementSibling.style.display='inline';">
                            <span style="display:none;">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                        @endif
                        <span class="avatar-edit"><i class="fa-solid fa-camera"></i></span>
                    </label>
                    <input id="avatar" name="avatar" type="file" accept="image/jpeg,image/png,image/webp"
                        class="visually-hidden" onchange="this.form.submit()">
                </form>
                <h1 class="h5 fw-bold mb-1">{{ $user->name }}</h1>
                <div class="text-secondary small mb-2">{{ $user->username ?: $user->email }}</div>
                <div class="d-flex justify-content-center flex-wrap gap-2 mb-3">
                    <span class="role-pill"><i
                            class="fa-solid fa-user-shield me-1"></i>{{ ucfirst(str_replace('_', ' ', $user->role ?? 'Pengguna')) }}</span>
                    <span class="active-pill"><i class="fa-solid fa-circle-check me-1"></i>Aktif</span>
                </div>

                <div class="row g-2">
                    <div class="col-4">
                        <div class="summary-tile h-100">
                            <i class="summary-icon fa-solid fa-phone"></i>
                            <span class="summary-label">Telepon</span>
                            <span class="summary-value">{{ $user->phone ?: 'Belum diisi' }}</span>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="summary-tile h-100">
                            <i class="summary-icon fa-solid fa-id-badge"></i>
                            <span class="summary-label">Username / NIP</span>
                            <span class="summary-value">{{ $user->username ?: 'Belum diisi' }}</span>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="summary-tile h-100">
                            <i class="summary-icon fa-solid fa-calendar-check"></i>
                            <span class="summary-label">Terdaftar</span>
                            <span class="summary-value">{{ optional($user->created_at)->format('d M Y') ?: '—' }}</span>
                        </div>
                    </div>
                </div>
            </section>

            <details class="info-card mb-2" open>
                <summary>
                    <span class="panel-icon"><i class="fa-regular fa-address-card"></i></span>
                    Informasi Pribadi &amp; Kontak
                </summary>
                <div class="panel-content pt-3">
                    <form method="POST" action="{{ route('profile.update') }}">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="name" class="field-label form-label mb-1">Nama Lengkap</label>
                            <input id="name" name="name" type="text"
                                class="form-control form-control-sm @error('name') is-invalid @enderror"
                                value="{{ old('name', $user->name) }}" maxlength="255" required autocomplete="name">
                            @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="email" class="field-label form-label mb-1">Email</label>
                            <input id="email" name="email" type="email"
                                class="form-control form-control-sm @error('email') is-invalid @enderror"
                                value="{{ old('email', $user->email) }}" maxlength="255" required autocomplete="email">
                            @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="username" class="field-label form-label mb-1">Username / NIP</label>
                            <input id="username" name="username" type="text"
                                class="form-control form-control-sm @error('username') is-invalid @enderror"
                                value="{{ old('username', $user->username) }}" maxlength="255" autocomplete="username">
                            @error('username')
                            <div class="invalid-feedback">{{ $message }}</div>@enderror
                            <div class="field-help mt-1">Boleh dikosongkan jika akun tidak memakai username.</div>
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="field-label form-label mb-1">Nomor telepon</label>
                            <input id="phone" name="phone" type="tel"
                                class="form-control form-control-sm @error('phone') is-invalid @enderror"
                                value="{{ old('phone', $user->phone) }}" maxlength="32" autocomplete="tel">
                            @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="school_name" class="field-label form-label mb-1">Nama sekolah</label>
                            <input id="school_name" name="school_name"
                                class="form-control form-control-sm @error('school_name') is-invalid @enderror"
                                value="{{ old('school_name', $user->school_name ?: 'SMK Informatika Sumedang') }}"
                                maxlength="255">
                            @error('school_name')
                            <div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="school_address" class="field-label form-label mb-1">Alamat sekolah</label>
                            <textarea id="school_address" name="school_address" rows="2"
                                class="form-control form-control-sm @error('school_address') is-invalid @enderror">{{ old('school_address', $user->school_address) }}</textarea>
                            @error('school_address')
                            <div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <button type="submit" class="btn btn-brand btn-sm w-100 fw-semibold">
                            <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Perubahan Profil
                        </button>
                    </form>
                </div>
            </details>

            <details class="info-card mb-2">
                <summary>
                    <span class="panel-icon"><i class="fa-solid fa-school"></i></span>
                    Data Sekolah &amp; Pelaporan
                </summary>
                <div class="panel-content pt-3">
                    <div class="small fw-semibold">{{ $user->school_name ?: 'SMK Informatika Sumedang' }}</div>
                    <p class="field-help mb-0">{{ $user->school_address ?: 'Alamat sekolah belum diisi' }}</p>
                    <a href="#name" class="small d-inline-block mt-2">Ubah informasi pada formulir profil</a>
                </div>
            </details>

            <details class="info-card mb-2">
                <summary>
                    <span class="panel-icon"><i class="fa-solid fa-shield-halved"></i></span>
                    Keamanan &amp; Kata Sandi
                </summary>
                <div class="panel-content pt-3">
                    <form method="POST" action="{{ route('profile.password.update') }}">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="current_password" class="field-label form-label mb-1">Kata Sandi Saat
                                Ini</label>
                            <input id="current_password" name="current_password" type="password"
                                class="form-control form-control-sm" required autocomplete="current-password">
                        </div>
                        <div class="mb-3">
                            <label for="password" class="field-label form-label mb-1">Kata Sandi Baru</label>
                            <input id="password" name="password" type="password" class="form-control form-control-sm"
                                minlength="8" required autocomplete="new-password">
                            <div class="field-help mt-1">Minimal 8 karakter.</div>
                        </div>
                        <div class="mb-3">
                            <label for="password_confirmation" class="field-label form-label mb-1">Konfirmasi Kata Sandi
                                Baru</label>
                            <input id="password_confirmation" name="password_confirmation" type="password"
                                class="form-control form-control-sm" minlength="8" required autocomplete="new-password">
                        </div>
                        <button type="submit" class="btn btn-outline-primary btn-sm w-100 fw-semibold">
                            <i class="fa-solid fa-key me-1"></i> Perbarui Kata Sandi
                        </button>
                    </form>
                </div>
            </details>

            <details class="info-card mb-3">
                <summary>
                    <span class="panel-icon"><i class="fa-solid fa-clock-rotate-left"></i></span>
                    Riwayat Aktivitas &amp; Sesi
                </summary>
                <div class="panel-content pt-3">
                    <p class="field-help mb-0">Riwayat aktivitas dan sesi belum dicatat oleh aplikasi.</p>
                </div>
            </details>

            <form action="{{ route('logout') }}" method="POST" class="mb-3">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm w-100 fw-semibold">
                    <i class="fa-solid fa-arrow-right-from-bracket me-1"></i> Keluar dari Akun
                </button>
            </form>
        </main>

        <nav class="bottom-nav d-flex justify-content-around py-2" aria-label="Navigasi utama">
            <a href="{{ route('admin.dashboard') }}" class="d-flex flex-column align-items-center gap-1">
                <i class="fa-solid fa-users"></i><span>Data Siswa</span>
            </a>
            <a href="{{ route('achievements.index') }}" class="d-flex flex-column align-items-center gap-1">
                <i class="fa-solid fa-trophy"></i><span>Prestasi</span>
            </a>
            <a href="{{ route('profile.show') }}" class="active d-flex flex-column align-items-center gap-1"
                aria-current="page">
                <i class="fa-solid fa-user"></i><span>Profil</span>
            </a>
        </nav>
    </div>
</body>

</html>
```[cite: 3]

<Steps>
    <Step subtitle="Di folder proyek \laragon\www" title="Simpan Kode ke resources/views/admin/profile.blade.php">
        Tempelkan kode di atas ke `resources/views/admin/profile.blade.php` bersama perubahan `ProfileController.php`
        sebelumnya[cite: 3].
        *Verification:* File `profile.blade.php` tersimpan tanpa error sintaks Blade.
    </Step>
    <Step subtitle="Di terminal \laragon\www" title="Commit dan Push ke Branch main">
        Jalankan perintah berikut untuk mengirim perubahan ke GitHub:
        ```bash
        git add app/Http/Controllers/ProfileController.php resources/views/admin/profile.blade.php
        git commit -m "Tampilkan avatar dari folder public dan fallback gambar"
        git push origin main
        ```
        *Verification:* *Push* ke `origin/main` berhasil dan *commit* baru muncul di repositori.
    </Step>
    <Step subtitle="Di dashboard Wasmer & browser" title="Tunggu Ready lalu Upload Ulang Foto Profil">
        Tunggu *deployment* di Wasmer berstatus **Ready**, buka halaman Detail Profil, *upload* ulang foto profil, lalu
        tekan `Ctrl + Shift + R`.
        *Verification:* Foto profil muncul penuh dan status permintaan gambar di tab **Network** bernilai `200`.
    </Step>
</Steps>

<ElicitationsGroup message="Langkah lanjutan setelah file di-push:">
    <Elicitation label="Gambar masih 404"
        query="Setelah di-push dan di-upload ulang, foto profil masih 404 di Wasmer. Apa yang harus dicek?" />
    <Elicitation label="Buat file default-avatar.png"
        query="Bagaimana cara menyiapkan file default-avatar.png di folder public/images/?" />
</ElicitationsGroup>