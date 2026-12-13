<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Karyawan Baru - Payroll Admin</title>

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <!-- Font Google (Inter) -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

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

    /* Custom Cards */
    .card-custom {
      border: 1px solid #f1f5f9;
      border-radius: 1rem;
      box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02), 0 2px 4px -2px rgba(0, 0, 0, 0.02);
      background-color: #ffffff;
    }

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
</head>
<body>

<div class="d-flex">
  <!-- SIDEBAR -->
  <aside class="sidebar d-flex flex-column justify-content-between p-3 position-fixed">
    <div>
      <div class="mb-4 ps-2 pt-2">
        <h5 class="fw-bold text-primary mb-0">Payroll Admin</h5>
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
    
    <!-- Top Navbar (Pencarian Dihapus) -->
    <div class="d-flex justify-content-end align-items-center mb-4">
      <div class="d-flex align-items-center gap-3">
        <button class="btn btn-light rounded-circle p-2 position-relative">
          <i class="bi bi-bell text-secondary"></i>
          <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle"></span>
        </button>
      </div>
    </div>

    <!-- Header Title -->
    <div class="d-flex align-items-center justify-content-between mb-4">
      <div>
        <h3 class="fw-bold text-dark mb-1">Tambah Karyawan Baru</h3>
        <p class="text-muted small mb-0">Isi formulir berikut untuk menambahkan anggota tim baru ke sistem.</p>
      </div>
      <a href="{{ route('karyawan.index') }}" class="btn btn-outline-secondary rounded-3 px-3">
        <i class="bi bi-arrow-left me-1"></i> Kembali
      </a>
    </div>

    <!-- FORM TAMBAH KARYAWAN -->
    <div class="card card-custom p-4 col-md-8">
      <form action="{{ route('karyawan.store') }}" method="POST">
        @csrf

        <div class="row g-3">
          <!-- NIK -->
          <div class="col-md-6">
            <label for="nik" class="form-label fw-semibold small text-secondary">Nomor Induk Karyawan (NIK)</label>
            <input type="text" name="nik" id="nik" class="form-control @error('nik') is-invalid @enderror" value="{{ old('nik') }}" placeholder="Contoh: 1029387" required>
            @error('nik')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <!-- Nama Lengkap -->
          <div class="col-md-6">
            <label for="nama" class="form-label fw-semibold small text-secondary">Nama Lengkap</label>
            <input type="text" name="nama" id="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama') }}" placeholder="Contoh: Budi Santoso" required>
            @error('nama')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <!-- Jabatan (Dinamis dari Controller) -->
          <div class="col-md-6">
            <label for="jabatan" class="form-label fw-semibold small text-secondary">Jabatan / Posisi</label>
            <select name="jabatan" id="jabatan" class="form-select @error('jabatan') is-invalid @enderror" required>
              <option value="" disabled {{ old('jabatan') ? '' : 'selected' }}>Pilih Jabatan</option>
              @foreach($jabatans as $jab)
                <option value="{{ $jab }}" {{ old('jabatan') == $jab ? 'selected' : '' }}>
                  {{ $jab }}
                </option>
              @endforeach
            </select>
            @error('jabatan')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <!-- Email / Kontak -->
          <div class="col-md-6">
            <label for="email" class="form-label fw-semibold small text-secondary">Alamat Email</label>
            <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="nama@email.com" required>
            @error('email')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <!-- Status -->
          <div class="col-md-6">
            <label for="status" class="form-label fw-semibold small text-secondary">Status Karyawan</label>
            <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
              <option value="Aktif" {{ old('status') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
              <option value="Cuti" {{ old('status') == 'Cuti' ? 'selected' : '' }}>Cuti</option>
              <option value="Nonaktif" {{ old('status') == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
            </select>
            @error('status')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <!-- Tombol Aksi -->
          <div class="col-12 pt-3 border-top d-flex justify-content-end gap-2">
            <a href="{{ route('karyawan.index') }}" class="btn btn-light px-4">Batal</a>
            <button type="submit" class="btn btn-primary px-4 fw-semibold">
              <i class="bi bi-check-lg me-1"></i> Simpan Karyawan
            </button>
          </div>
        </div>
      </form>
    </div>

  </main>
</div>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>