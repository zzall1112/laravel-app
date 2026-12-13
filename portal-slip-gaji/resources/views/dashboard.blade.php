<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin - Payroll System</title>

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
      z-index: 1000;
    }

    .main-content {
      margin-left: 250px;
      transition: margin 0.3s ease;
    }

    @media (max-width: 991.98px) {
      .sidebar {
        position: relative !important;
        width: 100%;
        min-height: auto;
      }
      .main-content {
        margin-left: 0;
      }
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
      transition: all 0.2s ease-in-out;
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

    /* Summary Icon Box */
    .summary-icon {
      width: 44px;
      height: 44px;
      border-radius: 0.75rem;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.25rem;
    }

    /* Custom Cards */
    .card-custom {
      border: 1px solid #f1f5f9;
      border-radius: 1rem;
      box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02), 0 2px 4px -2px rgba(0, 0, 0, 0.02);
      background-color: #ffffff;
    }

    /* Status Badges */
    .badge-terbayar {
      background-color: #dcfce7;
      color: #15803d;
      font-weight: 600;
      padding: 0.35em 0.75em;
      border-radius: 0.5rem;
    }

    .badge-proses {
      background-color: #fef9c3;
      color: #a16207;
      font-weight: 600;
      padding: 0.35em 0.75em;
      border-radius: 0.5rem;
    }

    .badge-batal {
      background-color: #ffe4e6;
      color: #be123c;
      font-weight: 600;
      padding: 0.35em 0.75em;
      border-radius: 0.5rem;
    }
  </style>
</head>
<body>

<div class="d-flex flex-column flex-lg-row">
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
  <main class="flex-grow-1 main-content p-4">
    
    <!-- Title -->
    <div class="mb-4">
      <h3 class="fw-bold text-dark mb-1">Ringkasan Sistem</h3>
      <p class="text-muted small mb-0">Pantau aktivitas payroll dan status slip gaji terkini.</p>
    </div>

    <!-- 1. SUMMARY CARDS (Diubah menjadi 2 kolom dan diperlebar agar seimbang) -->
    <div class="row g-3 mb-4">
      <div class="col-12 col-md-6">
        <div class="card card-custom p-3 h-100">
          <div class="d-flex align-items-center gap-3">
            <div class="summary-icon bg-primary-subtle text-primary">
              <i class="bi bi-people-fill"></i>
            </div>
            <div>
              <small class="text-muted text-uppercase fw-semibold" style="font-size: 0.7rem;">TOTAL KARYAWAN</small>
              <h4 class="fw-bold text-dark mb-0">{{ number_format($totalKaryawan ?? 0) }}</h4>
            </div>
          </div>
        </div>
      </div>

      <div class="col-12 col-md-6">
        <div class="card card-custom p-3 h-100">
          <div class="d-flex align-items-center gap-3">
            <div class="summary-icon bg-success-subtle text-success">
              <i class="bi bi-file-earmark-check-fill"></i>
            </div>
            <div>
              <small class="text-muted text-uppercase fw-semibold" style="font-size: 0.7rem;">SLIP BULAN INI</small>
              <h4 class="fw-bold text-dark mb-0">{{ number_format($slipBulanIni ?? 0) }}</h4>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- 2. SLIP GAJI TERBARU -->
    <div class="row">
      <div class="col-12">
        <div class="card card-custom p-4">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold text-dark mb-0">Slip Gaji Terbaru</h5>
          </div>

          <div class="table-responsive" style="max-height: 420px; overflow-y: auto;">
            <table class="table table-borderless align-middle mb-0">
              <thead class="text-muted border-bottom small sticky-top bg-white" style="z-index: 5;">
                <tr>
                  <th class="fw-semibold">Nama / NIK</th>
                  <th class="fw-semibold">Jabatan</th>
                  <th class="fw-semibold">Total Gaji</th>
                  <th class="fw-semibold">Status</th>
                  <th class="fw-semibold text-center">Aksi</th>
                </tr>
              </thead>
              <tbody class="small">
                @forelse ($recentSlips ?? [] as $slip)
                  <tr class="border-bottom">
                    <td>
                      <div class="fw-bold text-dark">{{ $slip->karyawan->nama ?? 'N/A' }}</div>
                      <div class="text-muted" style="font-size: 0.75rem;">NIK: {{ $slip->karyawan->nik ?? '-' }}</div>
                    </td>
                    <td class="text-secondary">
                      {{ $slip->karyawan->jabatan ?? '-' }}
                    </td>
                    <td class="fw-semibold text-dark">
                      Rp {{ number_format((float) ($slip->gaji_bersih ?? 0), 0, ',', '.') }}
                    </td>
                    <td>
                      @switch($slip->status ?? '')
                        @case('Terbayar')
                          <span class="badge badge-terbayar">Terbayar</span>
                          @break
                        @case('Proses')
                          <span class="badge badge-proses">Proses</span>
                          @break
                        @default
                          <span class="badge badge-batal">Batal</span>
                      @endswitch
                    </td>
                    <td class="text-center">
                      <a href="{{ route('slip-gaji.show', $slip->id ?? 1) }}" class="btn btn-sm btn-light text-secondary rounded-2">
                        <i class="bi bi-eye"></i>
                      </a>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="5" class="text-center text-muted py-4">Belum ada riwayat slip gaji yang diterbitkan.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

  </main>
</div>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>