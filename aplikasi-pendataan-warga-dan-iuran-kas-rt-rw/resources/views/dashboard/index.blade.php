@extends('layouts.app')

@section('content')
    <!-- Stat Cards Row -->
    <div class="row g-3 mb-4">
        <!-- Total Warga -->
        <div class="col-md-3">
            <div class="card card-stat p-3 bg-white h-100 border-0 shadow-sm rounded-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div class="bg-primary-subtle text-primary p-2 rounded-3">
                        <i class="bi bi-people-fill fs-5"></i>
                    </div>
                    <span class="badge bg-success-subtle text-success fw-semibold">+2 Baru</span>
                </div>
                <small class="text-muted">Total Warga</small>
                <h3 class="fw-bold text-dark mb-0">{{ number_format($totalWarga ?? 0) }}</h3>
            </div>
        </div>

        <!-- Kartu Keluarga -->
        <div class="col-md-3">
            <div class="card card-stat p-3 bg-white h-100 border-0 shadow-sm rounded-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div class="bg-info-subtle text-info p-2 rounded-3">
                        <i class="bi bi-card-heading fs-5"></i>
                    </div>
                </div>
                <small class="text-muted">Kartu Keluarga</small>
                <h3 class="fw-bold text-dark mb-0">{{ number_format($totalKK ?? 0) }}</h3>
                <small class="text-muted" style="font-size: 0.7rem;">Update data sistem</small>
            </div>
        </div>

        <!-- Iuran Bulan Ini -->
        <div class="col-md-3">
            <div class="card card-stat p-3 bg-white h-100 border-0 shadow-sm rounded-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div class="bg-success-subtle text-success p-2 rounded-3">
                        <i class="bi bi-cash-stack fs-5"></i>
                    </div>
                    @php
                        $target = 7500000;
                        $nominalIuran = $iuranBulanIniRaw ?? 0;
                        $persen = $target > 0 ? min(100, round(($nominalIuran / $target) * 100)) : 0;
                    @endphp
                    <span class="badge bg-success-subtle text-success fw-semibold">{{ $persen }}% Terkumpul</span>
                </div>
                <small class="text-muted">Iuran Bulan Ini</small>
                <h3 class="fw-bold text-dark mb-0">{{ $iuranBulanIni ?? 'Rp 0' }}</h3>
                <small class="text-muted" style="font-size: 0.7rem;">Dari target Rp 7.500.000</small>
            </div>
        </div>

        <!-- Saldo Kas -->
        <div class="col-md-3">
            <div class="card card-stat p-3 bg-white h-100 border-0 shadow-sm rounded-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div class="bg-primary-subtle text-primary p-2 rounded-3">
                        <i class="bi bi-wallet2 fs-5"></i>
                    </div>
                </div>
                <small class="text-muted">Saldo Kas Bersih</small>
                <h3 class="fw-bold text-primary mb-0">{{ $saldoKas ?? 'Rp 0' }}</h3>
                <small class="text-muted" style="font-size: 0.7rem;">Tersedia untuk operasional RT</small>
            </div>
        </div>
    </div>

    <!-- Chart Section -->
    <div class="card card-stat p-4 bg-white mb-4 border-0 shadow-sm rounded-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h5 class="fw-bold mb-0">Arus Kas Bulanan</h5>
                <small class="text-muted">Perbandingan pemasukan vs pengeluaran tahun {{ date('Y') }}</small>
            </div>
        </div>
        <div style="height: 280px;">
            <canvas id="arusKasChart"></canvas>
        </div>
    </div>

    <!-- Section Bawah: Tabel Pembayaran Terbaru -->
    <div class="row g-4">
        <!-- Tabel Pembayaran Terbaru (Lebar Penuh) -->
        <div class="col-12">
            <div class="card card-stat bg-white p-4 border-0 shadow-sm rounded-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold text-dark mb-0">Pembayaran Terbaru</h5>
                    <a href="{{ route('iuran-kas.index') }}"
                        class="text-primary text-decoration-none small fw-semibold d-flex align-items-center gap-1">
                        Lihat Semua <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table table-borderless align-middle mb-0">
                        <thead class="table-light rounded-3">
                            <tr class="text-muted small">
                                <th>Nama Warga</th>
                                <th>Jenis Iuran</th>
                                <th>Tanggal</th>
                                <th>Jumlah</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody class="small">
                            @forelse($pembayaranTerbaru as $pembayaran)
                                @php
                                    $isObject = is_object($pembayaran);
                                    $nama = $isObject ? ($pembayaran->warga->nama_lengkap ?? 'Warga') : ($pembayaran['nama'] ?? 'Warga');
                                    $jenis = $isObject ? ($pembayaran->jenis_iuran ?? 'Iuran Kas') : ($pembayaran['jenis_iuran'] ?? 'Iuran Kas');
                                    $tanggal = $isObject ? \Carbon\Carbon::parse($pembayaran->tanggal_bayar)->format('d M Y') : ($pembayaran['tanggal'] ?? '-');
                                    $jumlah = $isObject ? 'Rp ' . number_format($pembayaran->jumlah, 0, ',', '.') : ($pembayaran['jumlah'] ?? 'Rp 0');
                                    $status = $isObject ? ($pembayaran->status ?? 'Lunas') : ($pembayaran['status'] ?? 'Lunas');
                                    $inisial = strtoupper(substr($nama, 0, 2));
                                @endphp
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span
                                                class="bg-primary-subtle text-primary fw-bold rounded-circle d-flex align-items-center justify-content-center"
                                                style="width:32px; height:32px; font-size:0.75rem;">
                                                {{ $inisial }}
                                            </span>
                                            <span class="fw-semibold text-dark">{{ $nama }}</span>
                                        </div>
                                    </td>
                                    <td class="text-muted">{{ $jenis }}</td>
                                    <td class="text-muted">{{ $tanggal }}</td>
                                    <td class="fw-bold">{{ $jumlah }}</td>
                                    <td>
                                        @if(strtolower($status) === 'lunas')
                                            <span class="badge bg-success-subtle text-success px-2 py-1 rounded-pill">Lunas</span>
                                        @else
                                            <span class="badge bg-warning-subtle text-warning px-2 py-1 rounded-pill">Pending</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-3">Belum ada transaksi pembayaran.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Floating Add Button -->
    <div class="position-fixed bottom-0 end-0 p-4" style="z-index: 1050;">
        <a href="{{ route('iuran-kas.create') }}"
            class="btn btn-primary rounded-circle shadow-lg p-3 d-flex align-items-center justify-content-center"
            style="width: 50px; height: 50px;" title="Tambah Pembayaran Iuran">
            <i class="bi bi-plus-lg fs-4"></i>
        </a>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const ctx = document.getElementById('arusKasChart').getContext('2d');

            @php
                $labels = $chartLabels ?? ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
                $pemasukan = $dataPemasukan ?? array_fill(0, 12, 0);
                $pengeluaran = $dataPengeluaran ?? array_fill(0, 12, 0);
            @endphp

            const chartLabels = @json($labels);
            const dataPemasukan = @json($pemasukan);
            const dataPengeluaran = @json($pengeluaran);

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: chartLabels,
                    datasets: [
                        {
                            label: 'Total Pemasukan (Rp)',
                            data: dataPemasukan,
                            borderColor: '#0284c7',
                            backgroundColor: 'transparent',
                            borderWidth: 2.5,
                            tension: 0.4,
                            pointBackgroundColor: '#0284c7',
                            pointBorderColor: '#ffffff',
                            pointBorderWidth: 1.5,
                            pointRadius: 4,
                            pointHoverRadius: 6
                        },
                        {
                            label: 'Total Pengeluaran (Rp)',
                            data: dataPengeluaran,
                            borderColor: '#dc2626',
                            borderDash: [5, 5],
                            backgroundColor: 'transparent',
                            borderWidth: 2,
                            tension: 0.4,
                            pointBackgroundColor: '#dc2626',
                            pointBorderColor: '#ffffff',
                            pointBorderWidth: 1.5,
                            pointRadius: 4,
                            pointHoverRadius: 6
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'bottom',
                            align: 'center',
                            labels: {
                                usePointStyle: true,
                                pointStyle: 'circle',
                                boxWidth: 8,
                                boxHeight: 8,
                                padding: 15,
                                font: {
                                    family: "'Plus Jakarta Sans', sans-serif",
                                    size: 12
                                }
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function (context) {
                                    let label = context.dataset.label || '';
                                    let value = context.raw || 0;
                                    return label + ': Rp ' + new Intl.NumberFormat('id-ID').format(value);
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function (value) {
                                    if (value >= 1000000) {
                                        return (value / 1000000) + 'jt';
                                    }
                                    return new Intl.NumberFormat('id-ID').format(value);
                                },
                                font: {
                                    family: "'Plus Jakarta Sans', sans-serif",
                                    size: 11
                                },
                                color: '#64748b'
                            },
                            grid: {
                                color: '#e2e8f0'
                            }
                        },
                        x: {
                            grid: {
                                color: '#f1f5f9'
                            },
                            ticks: {
                                font: {
                                    family: "'Plus Jakarta Sans', sans-serif",
                                    size: 11
                                },
                                color: '#64748b'
                            }
                        }
                    }
                }
            });
        });
    </script>
@endpush