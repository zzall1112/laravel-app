@extends('layouts.app')

@section('content')
<div class="container-fluid px-0 pt-0 pb-4">
    <!-- Header Page -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="fw-bold text-dark mb-1">Manajemen Iuran Kas</h4>
            <p class="text-muted small mb-0">Kelola dan pantau pembayaran iuran bulanan warga secara efisien.</p>
        </div>
        
        {{-- Tombol mengarah langsung ke halaman create --}}
        <a href="{{ route('iuran-kas.create') }}" class="btn btn-primary rounded-3 px-3 py-2 fw-semibold d-flex align-items-center gap-2 shadow-sm">
            <i class="bi bi-plus-lg"></i> Tambah Pembayaran
        </a>
    </div>

    <!-- 4 Stat Cards Row -->
    <div class="row g-3 mb-4">
        <!-- Total Saldo Kas -->
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-3 p-3 bg-white border-start border-4 border-primary h-100">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div class="bg-primary-subtle text-primary p-2 rounded-3">
                        <i class="bi bi-wallet2 fs-5"></i>
                    </div>
                </div>
                <small class="text-muted d-block mb-1">Total Saldo Kas</small>
                <h4 class="fw-bold text-dark mb-0">Rp {{ number_format($totalPemasukan ?? 0, 0, ',', '.') }}</h4>
            </div>
        </div>

        <!-- Iuran Terkumpul Bulan Ini -->
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-3 p-3 bg-white border-start border-4 border-success h-100">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div class="bg-success-subtle text-success p-2 rounded-3">
                        <i class="bi bi-check-circle-fill fs-5"></i>
                    </div>
                </div>
                <small class="text-muted d-block mb-1">Pemasukan Bulan Ini</small>
                <h4 class="fw-bold text-dark mb-0">Rp {{ number_format($pemasukanBulanIni ?? 0, 0, ',', '.') }}</h4>
            </div>
        </div>

        <!-- Total Partisipasi Warga -->
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-3 p-3 bg-white border-start border-4 border-warning h-100">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div class="bg-warning-subtle text-warning p-2 rounded-3">
                        <i class="bi bi-people-fill fs-5"></i>
                    </div>
                </div>
                <small class="text-muted d-block mb-1">Total Warga Terdaftar</small>
                <h4 class="fw-bold text-dark mb-0">{{ count($wargaList) }} Warga</h4>
            </div>
        </div>

        <!-- Total KK -->
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-3 p-3 bg-white border-start border-4 border-dark h-100">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div class="bg-light text-dark p-2 rounded-3">
                        <i class="bi bi-house-door-fill fs-5"></i>
                    </div>
                </div>
                <small class="text-muted d-block mb-1">Total Kartu Keluarga</small>
                <h4 class="fw-bold text-dark mb-0">{{ count($kkList) }} KK</h4>
            </div>
        </div>
    </div>

    <!-- Riwayat Pembayaran Table Card -->
    <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
        <div class="card-body p-4">
            <!-- Header Table -->
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold text-dark mb-0">Riwayat Pembayaran</h5>
            </div>

            <!-- Table -->
            <div class="table-responsive">
                <table class="table align-middle table-hover mb-0">
                    <thead class="table-light text-uppercase text-muted" style="font-size: 0.75rem; letter-spacing: 0.5px;">
                        <tr>
                            <th>Nama Warga</th>
                            <th>Periode</th>
                            <th>Jumlah</th>
                            <th>Tanggal Bayar</th>
                            <th>Jenis Iuran</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        @forelse($iuranKas as $item)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="bg-primary text-white fw-bold rounded-circle d-flex align-items-center justify-content-center" style="width:34px; height:34px; font-size:0.75rem;">
                                        {{ strtoupper(substr($item->warga->nama_lengkap ?? 'W', 0, 2)) }}
                                    </span>
                                    <span class="fw-semibold text-dark">{{ $item->warga->nama_lengkap ?? 'Tanpa Nama' }}</span>
                                </div>
                            </td>
                            <td class="text-muted">
                                {{ \Carbon\Carbon::createFromDate(null, $item->periode_bulan, 1)->translatedFormat('F') }} {{ $item->periode_tahun }}
                            </td>
                            <td class="fw-bold text-dark">Rp {{ number_format($item->jumlah, 0, ',', '.') }}</td>
                            <td class="text-muted">{{ \Carbon\Carbon::parse($item->tanggal_bayar)->translatedFormat('d M Y') }}</td>
                            <td>{{ $item->jenis_iuran }}</td>
                            <td>
                                @if($item->status == 'Lunas')
                                    <span class="badge bg-success-subtle text-success px-2 py-1 rounded-pill">Lunas</span>
                                @else
                                    <span class="badge bg-warning-subtle text-warning px-2 py-1 rounded-pill">Pending</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('iuran-kas.show', $item->id) }}" class="btn btn-sm btn-link text-primary text-decoration-none fw-semibold p-0">
                                    <i class="bi bi-eye me-1"></i>Detail
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Belum ada data pembayaran iuran.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination Footer -->
            <div class="d-flex justify-content-between align-items-center mt-3 pt-2 border-top">
                <small class="text-muted">Menampilkan {{ $iuranKas->firstItem() ?? 0 }} - {{ $iuranKas->lastItem() ?? 0 }} dari {{ $iuranKas->total() }} catatan</small>
                <div>
                    {{ $iuranKas->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Section: Chart & Pengumuman Side Card -->
    <div class="row g-4">
        <!-- Trend Iuran Tahunan (Bar Chart Real) -->
        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4 bg-white p-4 h-100">
                <h5 class="fw-bold text-dark mb-1">Trend Iuran Tahunan</h5>
                <p class="text-muted small mb-3">Grafik akumulasi kas per bulan untuk tahun {{ $tahunSaatIni ?? date('Y') }}.</p>
                <div style="height: 240px;">
                    <canvas id="trendIuranChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Panel Pengumuman Kas -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 bg-primary text-white p-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    <h5 class="fw-bold mb-3">Pengumuman Kas</h5>
                    
                    <div class="bg-white bg-opacity-10 rounded-3 p-3 mb-3">
                        <small class="text-white-50 d-block mb-1" style="font-size: 0.7rem;">15 SEP {{ date('Y') }}</small>
                        <strong class="d-block mb-1 small">Rapat Bulanan</strong>
                        <p class="mb-0 text-white-50" style="font-size: 0.75rem;">Rapat bulanan untuk pembahasan alokasi dana perbaikan jalan masuk RT 04.</p>
                    </div>

                    <div class="bg-white bg-opacity-10 rounded-3 p-3 mb-3">
                        <small class="text-white-50 d-block mb-1" style="font-size: 0.7rem;">01 SEP {{ date('Y') }}</small>
                        <p class="mb-0 text-white-50" style="font-size: 0.75rem;">Batas akhir pembayaran iuran bulanan adalah tanggal 10 setiap bulannya.</p>
                    </div>
                </div>

                <a href="{{ route('pengumuman.index') }}" class="btn btn-light text-primary w-100 fw-semibold rounded-3 py-2 small shadow-sm">
                    Lihat Semua Pengumuman
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const ctx = document.getElementById('trendIuranChart').getContext('2d');
        
        // Mengambil data real yang dikirimkan oleh Controller
        const labels = {!! json_encode($chartLabels ?? ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des']) !!};
        const dataValues = {!! json_encode($chartData ?? [0,0,0,0,0,0,0,0,0,0,0,0]) !!};

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Total Kas (Rp)',
                    data: dataValues,
                    backgroundColor: '#3b82f6',
                    hoverBackgroundColor: '#1d4ed8',
                    borderRadius: 6,
                    borderSkipped: false
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let val = context.raw || 0;
                                return ' Total: Rp ' + new Intl.NumberFormat('id-ID').format(val);
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: '#f1f5f9' },
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
                            }
                        }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    });
</script>
@endpush