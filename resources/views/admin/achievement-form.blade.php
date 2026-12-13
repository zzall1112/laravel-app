<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPRESMA - {{ $achievement->exists ? 'Edit' : 'Buat' }} Laporan Prestasi</title>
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
                <a href="{{ route('achievements.index') }}"
                    class="d-flex align-items-center gap-2 text-decoration-none">
                    <img src="{{ asset('logo-sekolah.png') }}" class="brand-mark" alt="Logo SMK Informatika Sumedang">
                    <span><strong class="d-block text-dark">SIPRESMA</strong><small class="text-secondary">Laporan
                            Prestasi</small></span>
                </a>
                <a href="{{ route('profile.show') }}" class="btn btn-sm btn-light border rounded-circle text-primary"
                    aria-label="Profil akun"><i class="fa-solid fa-user"></i></a>
            </div>
        </header>
        <main class="p-3 p-md-4">
            <div class="small text-secondary mb-2"><a href="{{ route('achievements.index') }}"
                    class="text-secondary text-decoration-none">Laporan Prestasi</a><i
                    class="fa-solid fa-chevron-right mx-1"
                    style="font-size: .55rem;"></i>{{ $achievement->exists ? 'Edit' : 'Buat Laporan' }}</div>
            <h1 class="h4 fw-bold mb-3">{{ $achievement->exists ? 'Edit Laporan Prestasi' : 'Buat Laporan Prestasi' }}
            </h1>
            @if ($errors->any())
                <div class="alert alert-danger small">
                    <ul class="mb-0 ps-3">@foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @endif
            <section class="form-card p-3 p-md-4">
                <form method="POST" enctype="multipart/form-data"
                    action="{{ $achievement->exists ? route('achievements.update', $achievement) : route('achievements.store') }}">
                    @csrf
                    @if ($achievement->exists) @method('PUT') @endif
                    <div class="mb-3">
                        <label for="student_id" class="form-label fw-semibold small">Siswa</label>
                        <select id="student_id" name="student_id"
                            class="form-select @error('student_id') is-invalid @enderror" required>
                            <option value="">Pilih siswa</option>
                            @foreach ($students as $student)
                                <option value="{{ $student->id }}" @selected((string) old('student_id', $achievement->student_id) === (string) $student->id)>{{ $student->name }} —
                                    {{ $student->nis }} ({{ $student->class_name }})</option>
                            @endforeach
                        </select>
                        @error('student_id')
                        <div class="invalid-feedback">{{ $message }}</div>@enderror
                        @if ($students->isEmpty())
                        <div class="form-text text-danger">Tambahkan data siswa terlebih dahulu.</div>@endif
                    </div>
                    <div class="mb-3">
                        <label for="title" class="form-label fw-semibold small">Nama prestasi / kejuaraan</label>
                        <input id="title" name="title" class="form-control @error('title') is-invalid @enderror"
                            value="{{ old('title', $achievement->title) }}" maxlength="255" required>
                        @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label for="organizer" class="form-label fw-semibold small">Penyelenggara</label>
                        <input id="organizer" name="organizer"
                            class="form-control @error('organizer') is-invalid @enderror"
                            value="{{ old('organizer', $achievement->organizer) }}" maxlength="255">
                        @error('organizer')
                        <div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label for="category" class="form-label fw-semibold small">Kategori</label>
                            <select id="category" name="category"
                                class="form-select @error('category') is-invalid @enderror" required>
                                @foreach (\App\Models\Achievement::CATEGORIES as $category)
                                    <option value="{{ $category }}" @selected(old('category', $achievement->category) === $category)>{{ ucfirst($category) }}</option>
                                @endforeach
                            </select>
                            @error('category')
                            <div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-sm-6">
                            <label for="level" class="form-label fw-semibold small">Tingkat</label>
                            <select id="level" name="level" class="form-select @error('level') is-invalid @enderror"
                                required>
                                @foreach (\App\Models\Achievement::LEVELS as $level)
                                    <option value="{{ $level }}" @selected(old('level', $achievement->level) === $level)>
                                        {{ ucfirst($level) }}</option>
                                @endforeach
                            </select>
                            @error('level')
                            <div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="row g-3 mt-0">
                        <div class="col-sm-6">
                            <label for="award" class="form-label fw-semibold small">Penghargaan / peringkat</label>
                            <input id="award" name="award" class="form-control @error('award') is-invalid @enderror"
                                value="{{ old('award', $achievement->award) }}" maxlength="255"
                                placeholder="Contoh: Juara 1">
                            @error('award')
                            <div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-sm-6">
                            <label for="achieved_at" class="form-label fw-semibold small">Tanggal prestasi</label>
                            <input id="achieved_at" name="achieved_at" type="date"
                                class="form-control @error('achieved_at') is-invalid @enderror"
                                value="{{ old('achieved_at', $achievement->achieved_at?->format('Y-m-d')) }}" required>
                            @error('achieved_at')
                            <div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="mt-3 mb-3">
                        <label for="certificate" class="form-label fw-semibold small">Sertifikat / bukti</label>
                        <input id="certificate" name="certificate" type="file" accept=".pdf,.jpg,.jpeg,.png"
                            class="form-control @error('certificate') is-invalid @enderror">
                        <div class="form-text">PDF, JPG, atau PNG; maksimal 10 MB.</div>
                        @error('certificate')
                        <div class="invalid-feedback">{{ $message }}</div>@enderror
                        @if ($achievement->certificate_path)
                            <a href="{{ route('achievements.certificate', $achievement) }}"
                                target="_blank" rel="noopener" class="small">Lihat berkas saat ini</a>
                        @endif
                    </div>
                    <div class="mb-4">
                        <label for="notes" class="form-label fw-semibold small">Catatan tambahan</label>
                        <textarea id="notes" name="notes" rows="3"
                            class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $achievement->notes) }}</textarea>
                        @error('notes')
                        <div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    @if ($achievement->exists)
                        <div class="alert alert-info small">Setelah disimpan, laporan akan kembali ke status menunggu
                            verifikasi.</div>
                    @endif
                    <div class="d-flex gap-2">
                        <a href="{{ route('achievements.index') }}" class="btn btn-light border flex-grow-1">Batal</a>
                        <button type="submit" class="btn btn-brand fw-semibold flex-grow-1"><i
                                class="fa-solid fa-floppy-disk me-1"></i> Simpan Laporan</button>
                    </div>
                </form>
            </section>
        </main>
    </div>
</body>

</html>