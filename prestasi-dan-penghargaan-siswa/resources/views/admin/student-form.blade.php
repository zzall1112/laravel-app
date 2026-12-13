<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPRESMA - {{ $student->exists ? 'Edit' : 'Tambah' }} Siswa</title>
    <link rel="icon" type="image/png" href="{{ asset('logo-sekolah.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            min-height: 100vh;
            background: #f4f7ff;
            color: #17233e;
            font-size: .875rem;
        }

        .app-shell {
            width: min(100%, 760px);
            min-height: 100vh;
            margin: 0 auto;
            background: #fff;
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

        .form-card {
            border: 1px solid #e7ecf5;
            border-radius: 16px;
            box-shadow: 0 4px 14px rgba(19, 48, 105, .045);
        }

        .btn-brand {
            border-color: #123b91;
            background: #123b91;
            color: #fff;
        }

        .btn-brand:hover {
            border-color: #0b2d73;
            background: #0b2d73;
            color: #fff;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/interactions.css') }}">
</head>

<body>
    <div class="app-shell">
        <header class="topbar">
            <div class="px-3 py-2 d-flex justify-content-between align-items-center">
                <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none">
                    <img src="{{ asset('logo-sekolah.png') }}" class="brand-mark" alt="Logo SMK Informatika Sumedang">
                    <span><strong class="d-block text-dark">SIPRESMA</strong><small class="text-secondary">Data
                            Siswa</small></span>
                </a>
                <a href="{{ route('profile.show') }}" class="btn btn-sm btn-light border rounded-circle text-primary"
                    aria-label="Profil akun"><i class="fa-solid fa-user"></i></a>
            </div>
        </header>
        <main class="p-3 p-md-4">
            <div class="small text-secondary mb-2">
                <a href="{{ route('admin.dashboard') }}" class="text-secondary text-decoration-none">Data Siswa</a>
                <i class="fa-solid fa-chevron-right mx-1" style="font-size: .55rem;"></i>
                {{ $student->exists ? 'Edit Siswa' : 'Tambah Siswa' }}
            </div>
            <h1 class="h4 fw-bold mb-3">{{ $student->exists ? 'Edit Data Siswa' : 'Tambah Siswa' }}</h1>

            @if ($errors->any())
                <div class="alert alert-danger small">
                    <ul class="mb-0 ps-3">@foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @endif

            <section class="form-card p-3 p-md-4">
                <form method="POST"
                    action="{{ $student->exists ? route('students.update', $student) : route('students.store') }}">
                    @csrf
                    @if ($student->exists) @method('PUT') @endif
                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold small">Nama lengkap</label>
                        <input id="name" name="name" class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', $student->name) }}" maxlength="255" required>
                        @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label for="nis" class="form-label fw-semibold small">NIS</label>
                            <input id="nis" name="nis" class="form-control @error('nis') is-invalid @enderror"
                                value="{{ old('nis', $student->nis) }}" maxlength="32" required>
                            @error('nis')
                            <div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-sm-6">
                            <label for="nisn" class="form-label fw-semibold small">NISN <span
                                    class="text-secondary fw-normal">(opsional)</span></label>
                            <input id="nisn" name="nisn" class="form-control @error('nisn') is-invalid @enderror"
                                value="{{ old('nisn', $student->nisn) }}" maxlength="32">
                            @error('nisn')
                            <div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="mt-3 mb-3">
                        <label for="class_name" class="form-label fw-semibold small">Kelas</label>
                        <input id="class_name" name="class_name"
                            class="form-control @error('class_name') is-invalid @enderror"
                            value="{{ old('class_name', $student->class_name) }}" placeholder="Contoh: XII RPL 2"
                            maxlength="80" required>
                        @error('class_name')
                        <div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-4">
                        <label for="is_active" class="form-label fw-semibold small">Status siswa</label>
                        <select id="is_active" name="is_active" class="form-select" required>
                            <option value="1" @selected(old('is_active', $student->exists ? (int) $student->is_active : 1) == 1)>Aktif</option>
                            <option value="0" @selected(old('is_active', $student->exists ? (int) $student->is_active : 1) == 0)>Tidak aktif</option>
                        </select>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ $student->exists ? route('students.show', $student) : route('admin.dashboard') }}"
                            class="btn btn-light border flex-grow-1">Batal</a>
                        <button type="submit" class="btn btn-brand fw-semibold flex-grow-1"><i
                                class="fa-solid fa-floppy-disk me-1"></i> Simpan Siswa</button>
                    </div>
                </form>
            </section>
        </main>
    </div>
</body>

</html>