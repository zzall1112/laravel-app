@extends('layouts.app')

@section('content')
    <div class="container-fluid p-0">
        {{-- Header Section --}}
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
            <div>
                <h4 class="fw-bold text-dark mb-1">Laporan Keuangan</h4>
                <p class="text-muted small mb-0">Kelola dan tinjau data pemasukan serta pengeluaran kas warga.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('laporan.export.excel', request()->all()) }}"
                    class="btn btn-light border fw-semibold px-3 py-2 rounded-3 text-secondary border-0 shadow-sm"
                    style="background-color: #e2e8f0;">
                    <i class="bi bi-file-earmark-excel me-1"></i> Ekspor Excel
                </a>
                <a href="{{ route('laporan.export.pdf', request()->all()) }}"
                    class="btn btn-primary fw-semibold px-3 py-2 rounded-3 shadow-sm"
                    style="background-color: #1e3a8a; border-color: #1e3a8a;">
                    <i class="bi bi-file-earmark-pdf me-1"></i> Ekspor PDF
                </a>
            </div>
        </div>

        {{-- Filter Section --}}
        <div class="card border-0 rounded-4 shadow-sm mb-4">
            <div class="card-body p-3">
                <form method="GET" action="{{ route('laporan.index') }}" class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label text-uppercase text-muted fw-bold style-label">Pilih Tahun</label>
                        <select name="tahun" class="form-select bg-light border-0 py-2 rounded-3 text-secondary fw-medium">
                            @foreach([2024, 2025, 2026] as $y)
                                <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label text-uppercase text-muted fw-bold style-label">Pilih Bulan</label>
                        <select name="bulan" class="form-select bg-light border-0 py-2 rounded-3 text-secondary fw-medium">
                            @foreach(range(1, 12) as $m)
                                <option value="{{ sprintf('%02d', $m) }}" {{ $bulan == $m ? 'selected' : '' }}>
                                    {{ DateTime::createFromFormat('!m', $m)->format('F') }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label text-uppercase text-muted fw-bold style-label">Kategori Kas</label>
                        <select name="kategori"
                            class="form-select bg-light border-0 py-2 rounded-3 text-secondary fw-medium">
                            <option value="semua" {{ $kategori == 'semua' ? 'selected' : '' }}>Semua Kas</option>
                            <option value="iuran" {{ $kategori == 'iuran' ? 'selected' : '' }}>Iuran Warga</option>
                            <option value="donasi" {{ $kategori == 'donasi' ? 'selected' : '' }}>Donasi</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary btn-apply-filter w-100 py-2 rounded-3 fw-semibold border-0 shadow-sm">
                            <i class="bi bi-filter me-1"></i> Terapkan Filter
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Cards Summary --}}
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card border-0 rounded-4 shadow-sm p-3 border-start border-4 border-primary h-100"
                    style="background-color: #eff6ff;">
                    <span class="text-uppercase text-muted fw-bold style-label">Total Pemasukan</span>
                    <h3 class="fw-bold text-dark mt-1 mb-0">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</h3>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 rounded-4 shadow-sm p-3 border-start border-4 border-danger h-100"
                    style="background-color: #fef2f2;">
                    <span class="text-uppercase text-muted fw-bold style-label">Total Pengeluaran</span>
                    <h3 class="fw-bold text-dark mt-1 mb-0">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</h3>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 rounded-4 shadow-sm p-3 border-start border-4 border-dark h-100 bg-white">
                    <span class="text-uppercase text-muted fw-bold style-label">Saldo Akhir</span>
                    <h3 class="fw-bold text-dark mt-1 mb-0">Rp {{ number_format($saldoAkhir, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>

        {{-- Chart & Tabel --}}
        <div class="row g-3 mb-4">
            <div class="col-lg-12">
                <div class="card border-0 rounded-4 shadow-sm p-4">
                    <h6 class="fw-bold text-dark mb-3">Tren Bulanan ({{ $tahun }})</h6>
                    <div style="height: 220px; position: relative;">
                        <canvas id="trenBulananChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tabel Transaksi --}}
        <div class="card border-0 rounded-4 shadow-sm overflow-hidden">
            <div class="p-3 px-4 d-flex justify-content-between align-items-center border-bottom bg-white">
                <h6 class="fw-bold text-dark mb-0">Rincian Transaksi Terkini</h6>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 text-sm">
                    <thead class="table-light">
                        <tr class="text-uppercase text-muted style-label">
                            <th class="py-3 px-4">Tanggal</th>
                            <th class="py-3 px-4">Keterangan</th>
                            <th class="py-3 px-4">Tipe</th>
                            <th class="py-3 px-4">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaksi as $item)
                            <tr>
                                <td class="px-4 text-muted small">
                                    {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d M Y') }}
                                </td>
                                <td class="px-4 fw-semibold text-dark">
                                    {{ $item->keterangan ?? '-' }}
                                </td>
                                <td class="px-4">
                                    <span
                                        class="badge {{ $item->tipe == 'Pemasukan' ? 'bg-primary-subtle text-primary' : 'bg-danger-subtle text-danger' }} rounded-pill px-3 py-1">
                                        {{ $item->tipe }}
                                    </span>
                                </td>
                                <td class="px-4 fw-bold {{ $item->tipe == 'Pemasukan' ? 'text-primary' : 'text-danger' }}">
                                    Rp {{ number_format($item->jumlah, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">
                                    Belum ada transaksi pada periode ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @push('styles')
        <style>
            .btn-apply-filter {
                background-color: #2563eb !important;
                color: #ffffff !important;
                transition: all 0.2s ease-in-out;
            }

            .btn-apply-filter:hover {
                background-color: #1d4ed8 !important;
                box-shadow: 0 4px 12px rgba(37, 99, 235, 0.35) !important;
                transform: translateY(-1px);
            }

            .btn-apply-filter:active {
                background-color: #1e40af !important;
                transform: translateY(0);
            }
        </style>
    @endpush

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            const ctx = document.getElementById('trenBulananChart').getContext('2d');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                    datasets: [{
                        label: 'Pemasukan',
                        data: @json($chartPemasukan),
                        borderColor: '#1e3a8a',
                        borderWidth: 2,
                        backgroundColor: 'rgba(30, 58, 138, 0.05)',
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });
        </script>
    @endpush
@endsection