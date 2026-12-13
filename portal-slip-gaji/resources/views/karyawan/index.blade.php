<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Karyawan - Payroll Admin</title>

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

    /* Status Badges */
    .badge-aktif {
      background-color: #dcfce7;
      color: #15803d;
      font-weight: 600;
      padding: 0.35em 0.75em;
      border-radius: 0.5rem;
    }
    .badge-cuti {
      background-color: #fef9c3;
      color: #a16207;
      font-weight: 600;
      padding: 0.35em 0.75em;
      border-radius: 0.5rem;
    }
    .badge-nonaktif {
      background-color: #fee2e2;
      color: #b91c1c;
      font-weight: 600;
      padding: 0.35em 0.75em;
      border-radius: 0.5rem;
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

    <!-- Tombol Keluar/Logout -->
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

    <!-- Header Title & Form Filter/Pencarian -->
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h3 class="fw-bold text-dark mb-1">Data Karyawan</h3>
        <p class="text-muted small mb-0">Kelola informasi dan status seluruh karyawan perusahaan.</p>
      </div>

      <!-- FORM FILTER & PENCARIAN -->
      <form action="{{ route('karyawan.index') }}" method="GET" class="d-flex gap-2">
        <!-- Input Cari NIK atau Nama -->
        <div class="input-group" style="width: 260px;">
          <span class="input-group-text bg-white border-end-0 rounded-start-3 text-muted ps-3">
            <i class="bi bi-search"></i>
          </span>
          <input type="text" 
                 name="search" 
                 class="form-control border-start-0 rounded-end-3 py-2 bg-white" 
                 placeholder="Cari NIK atau Nama..." 
                 value="{{ request('search') }}"
                 onchange="this.form.submit()">
        </div>

        <!-- Filter Jabatan -->
        <select name="jabatan" 
                class="form-select bg-white rounded-3 border-light-subtle" 
                style="width: 180px;" 
                onchange="this.form.submit()">
          <option value="">Semua Jabatan</option>
          @foreach($jabatans as $jab)
            <option value="{{ $jab }}" {{ request('jabatan') == $jab ? 'selected' : '' }}>
              {{ $jab }}
            </option>
          @endforeach
        </select>

        <!-- Reset Button bila ada filter aktif -->
        @if(request('search') || request('jabatan'))
          <a href="{{ route('karyawan.index') }}" class="btn btn-outline-secondary rounded-3" title="Reset Filter">
            <i class="bi bi-x-circle"></i>
          </a>
        @endif

        <!-- Tombol Tambah Karyawan -->
        <a href="{{ route('karyawan.create') }}" class="btn btn-primary rounded-3 px-3 d-flex align-items-center gap-2 fw-semibold ms-1">
          <i class="bi bi-plus-lg"></i>
          <span>Tambah Karyawan</span>
        </a>
      </form>
    </div>

    <!-- TABEL DATA KARYAWAN -->
    <div class="card card-custom p-4">
      <div class="table-responsive">
        <table class="table table-borderless align-middle mb-0">
          <thead class="text-muted border-bottom small">
            <tr>
              <th class="fw-semibold">Foto</th>
              <th class="fw-semibold">NIK</th>
              <th class="fw-semibold">Nama Lengkap</th>
              <th class="fw-semibold">Jabatan</th>
              <th class="fw-semibold">Kontak</th>
              <th class="fw-semibold">Status</th>
              <th class="fw-semibold text-center">Aksi</th>
            </tr>
          </thead>
          <tbody class="small">
            @forelse ($karyawans as $karyawan)
              <tr class="border-bottom">
                <td>
                  <div class="avatar-circle">
                    {{ strtoupper(substr($karyawan->nama ?? 'K', 0, 1)) }}
                  </div>
                </td>
                <td class="fw-semibold text-dark">{{ $karyawan->nik ?? '-' }}</td>
                <td class="fw-bold text-dark">{{ $karyawan->nama ?? '-' }}</td>
                <td class="text-secondary">{{ $karyawan->jabatan ?? '-' }}</td>
                <td class="text-secondary">{{ $karyawan->email ?? '-' }}</td>
                <td>
                  @php
                    $status = $karyawan->status ?? 'Aktif';
                    $badgeClass = 'badge-aktif';
                    if ($status == 'Cuti') $badgeClass = 'badge-cuti';
                    if ($status == 'Nonaktif') $badgeClass = 'badge-nonaktif';
                  @endphp
                  <span class="badge {{ $badgeClass }}">
                    {{ $status }}
                  </span>
                </td>
                <td class="text-center">
                  <div class="d-flex justify-content-center gap-2">
                    <a href="{{ route('karyawan.edit', $karyawan->id ?? 1) }}" class="btn btn-sm btn-light text-secondary rounded-2"><i class="bi bi-pencil"></i></a>
                    <form action="{{ route('karyawan.destroy', $karyawan->id ?? 1) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-light text-danger rounded-2"><i class="bi bi-trash"></i></button>
                    </form>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="7" class="text-center text-muted py-4">Data karyawan tidak ditemukan.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <!-- Footer Info Jumlah Data -->
      <div class="pt-3 border-top mt-3 text-muted small">
        Menampilkan {{ count($karyawans) }} dari {{ count($karyawans) }} Karyawan
      </div>
    </div>

  </main>
</div>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>