@extends('layouts.app')

@section('content')
<div class="container-fluid px-0 pt-0 pb-4">
    <!-- Flash Alert Notification -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm mb-3" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm mb-3" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> Mohon periksa kembali inputan Anda.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Header Page -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
        <div>
            <h4 class="fw-bold text-dark mb-1">Manajemen Kas RT</h4>
            <p class="text-muted small mb-0">Monitor iuran masuk dan kelola alokasi pengeluaran kas lingkungan dengan transparan.</p>
        </div>
        <div>
            {{-- Tombol Ekspor Laporan --}}
            <a href="{{ route('pengeluaran-kas.export') }}" class="btn btn-light border rounded-3 px-3 py-2 d-inline-flex align-items-center gap-2 text-secondary shadow-sm">
                <i class="bi bi-download"></i> Ekspor Laporan
            </a>
        </div>
    </div>

    <!-- Stat Cards Row -->
    <div class="row g-3 mb-4">
        <!-- Saldo Kas Saat Ini -->
        <div class="col-12 col-md-4">
            <div class="card bg-primary text-white p-3 rounded-4 border-0 shadow-sm h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="small fw-light">Saldo Kas Saat Ini</span>
                    <div class="bg-white bg-opacity-25 rounded-3 p-2 d-flex align-items-center justify-content-center" style="width:36px; height:36px;">
                        <i class="bi bi-bank fs-5"></i>
                    </div>
                </div>
                <h2 class="fw-bold mb-0">Rp {{ number_format($saldoKas ?? 0, 0, ',', '.') }}</h2>
            </div>
        </div>

        <!-- Total Pemasukan -->
        <div class="col-12 col-md-4">
            <div class="card bg-white p-3 rounded-4 border-0 shadow-sm h-100">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted small">Total Pemasukan (Bulan Ini)</span>
                    <div class="bg-success-subtle text-success rounded-3 p-2 d-flex align-items-center justify-content-center" style="width:36px; height:36px;">
                        <i class="bi bi-arrow-down-left fs-5"></i>
                    </div>
                </div>
                <h3 class="fw-bold text-dark mb-1">Rp {{ number_format($totalPemasukan ?? 0, 0, ',', '.') }}</h3>
                <small class="text-muted" style="font-size: 0.75rem;">Total {{ $totalKK ?? 124 }} Kartu Keluarga</small>
            </div>
        </div>

        <!-- Total Pengeluaran -->
        <div class="col-12 col-md-4">
            <div class="card bg-white p-3 rounded-4 border-0 shadow-sm h-100">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted small">Total Pengeluaran (Bulan Ini)</span>
                    <div class="bg-danger-subtle text-danger rounded-3 p-2 d-flex align-items-center justify-content-center" style="width:36px; height:36px;">
                        <i class="bi bi-arrow-up-right fs-5"></i>
                    </div>
                </div>
                <h3 class="fw-bold text-dark mb-1">Rp {{ number_format($totalPengeluaran ?? 0, 0, ',', '.') }}</h3>
                <small class="text-muted" style="font-size: 0.75rem;">{{ $persentaseAnggaran ?? '45%' }} dari target anggaran operasional</small>
            </div>
        </div>
    </div>

    <!-- Main Content: Form & Tabel -->
    <div class="row g-4 mb-4">
        <!-- Form Tambah Pengeluaran -->
        <div class="col-12 col-lg-4">
            <div class="card bg-white p-4 rounded-4 border-0 shadow-sm h-100">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div class="border border-primary text-primary rounded-circle d-flex align-items-center justify-content-center" style="width:28px; height:28px;">
                        <i class="bi bi-plus-lg fs-6"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-0">Tambah Pengeluaran</h5>
                </div>

                <form action="{{ route('pengeluaran-kas.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-semibold">Kategori Pengeluaran</label>
                        <select name="kategori" class="form-select border-0 bg-light rounded-3 py-2 @error('kategori') is-invalid @enderror" required>
                            <option value="" disabled selected>-- Pilih Kategori --</option>
                            <option value="Kebersihan" {{ old('kategori') == 'Kebersihan' ? 'selected' : '' }}>Kebersihan & Sampah</option>
                            <option value="Listrik & Air" {{ old('kategori') == 'Listrik & Air' ? 'selected' : '' }}>Listrik & Air</option>
                            <option value="Keamanan" {{ old('kategori') == 'Keamanan' ? 'selected' : '' }}>Keamanan</option>
                            <option value="Lingkungan" {{ old('kategori') == 'Lingkungan' ? 'selected' : '' }}>Lingkungan</option>
                            <option value="Lain-lain" {{ old('kategori') == 'Lain-lain' ? 'selected' : '' }}>Lain-lain</option>
                        </select>
                        @error('kategori')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-semibold">Jumlah Nominal (Rp)</label>
                        <input type="number" name="jumlah" min="1" class="form-control border-0 bg-light rounded-3 py-2 @error('jumlah') is-invalid @enderror" placeholder="0" value="{{ old('jumlah') }}" required>
                        @error('jumlah')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-semibold">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control border-0 bg-light rounded-3 py-2 @error('tanggal') is-invalid @enderror" value="{{ old('tanggal', date('Y-m-d')) }}" required>
                        @error('tanggal')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-muted small fw-semibold">Deskripsi / Keperluan</label>
                        <textarea name="deskripsi" class="form-control border-0 bg-light rounded-3 @error('deskripsi') is-invalid @enderror" rows="3" placeholder="Contoh: Perbaikan lampu jalan blok A3..." required>{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 rounded-3 fw-semibold">Simpan Pengeluaran</button>
                </form>
            </div>
        </div>

        <!-- Tabel Riwayat Pengeluaran Kas -->
        <div class="col-12 col-lg-8">
            <div class="card bg-white p-4 rounded-4 border-0 shadow-sm h-100 d-flex flex-column justify-content-between">
                <div>
                    <!-- Header Tabel & Tombol Aksi Interaktif -->
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold text-dark mb-0">Riwayat Pengeluaran Kas</h5>
                        
                        <div class="d-flex gap-2">
                            <!-- 1. DROPDOWN FILTER -->
                            <div class="dropdown">
                                <button class="btn btn-sm btn-light border rounded-circle" type="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" title="Filter Data">
                                    <i class="bi bi-funnel"></i>
                                </button>
                                
                                <form action="{{ url()->current() }}" method="GET" class="dropdown-menu dropdown-menu-end p-3 shadow-lg border-0 rounded-4" style="width: 270px;">
                                    <h6 class="fw-bold mb-3 text-dark">Filter Pengeluaran</h6>
                                    
                                    <div class="mb-2">
                                        <label class="form-label text-muted small fw-semibold mb-1">Kategori</label>
                                        <select name="kategori" class="form-select form-select-sm bg-light border-0">
                                            <option value="">Semua Kategori</option>
                                            <option value="Kebersihan" {{ request('kategori') == 'Kebersihan' ? 'selected' : '' }}>Kebersihan</option>
                                            <option value="Listrik & Air" {{ request('kategori') == 'Listrik & Air' ? 'selected' : '' }}>Listrik & Air</option>
                                            <option value="Keamanan" {{ request('kategori') == 'Keamanan' ? 'selected' : '' }}>Keamanan</option>
                                            <option value="Lingkungan" {{ request('kategori') == 'Lingkungan' ? 'selected' : '' }}>Lingkungan</option>
                                            <option value="Lain-lain" {{ request('kategori') == 'Lain-lain' ? 'selected' : '' }}>Lain-lain</option>
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label text-muted small fw-semibold mb-1">Bulan & Tahun</label>
                                        <input type="month" name="bulan" class="form-control form-control-sm bg-light border-0" value="{{ request('bulan') }}">
                                    </div>

                                    <div class="d-flex gap-2 pt-1">
                                        <button type="submit" class="btn btn-primary btn-sm w-100 rounded-2 fw-semibold">Terapkan</button>
                                        <a href="{{ url()->current() }}" class="btn btn-light btn-sm w-100 rounded-2 border">Reset</a>
                                    </div>
                                </form>
                            </div>

                            <!-- 2. DROPDOWN TITIK TIGA (OPSI) -->
                            <div class="dropdown">
                                <button class="btn btn-sm btn-light border rounded-circle" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Opsi Lainnya">
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>
                                
                                <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-3 py-2">
                                    <li><h6 class="dropdown-header text-uppercase small fw-bold">Urutkan Data</h6></li>
                                    <li><a class="dropdown-item small" href="{{ request()->fullUrlWithQuery(['sort' => 'terbaru']) }}"><i class="bi bi-sort-down me-2"></i>Tanggal Terbaru</a></li>
                                    <li><a class="dropdown-item small" href="{{ request()->fullUrlWithQuery(['sort' => 'terlama']) }}"><i class="bi bi-sort-up me-2"></i>Tanggal Terlama</a></li>
                                    <li><a class="dropdown-item small" href="{{ request()->fullUrlWithQuery(['sort' => 'nominal_tertinggi']) }}"><i class="bi bi-arrow-down-right me-2"></i>Nominal Tertinggi</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><h6 class="dropdown-header text-uppercase small fw-bold">Aksi</h6></li>
                                    <li><a class="dropdown-item small" href="#" onclick="window.print()"><i class="bi bi-printer me-2"></i>Cetak Tabel</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Tabel Data -->
                    <div class="table-responsive">
                        <table class="table table-borderless align-middle mb-0">
                            <thead class="table-light rounded-3 text-muted" style="font-size:0.75rem;">
                                <tr>
                                    <th>KATEGORI</th>
                                    <th>JUMLAH</th>
                                    <th>TANGGAL</th>
                                    <th>DESKRIPSI</th>
                                </tr>
                            </thead>
                            <tbody class="small">
                                @forelse($riwayatPengeluaran as $item)
                                    @php
                                        [$iconClass, $colorClass] = match($item->kategori) {
                                            'Kebersihan' => ['bi-basket', 'text-primary bg-primary-subtle'],
                                            'Listrik & Air' => ['bi-lightbulb', 'text-warning bg-warning-subtle'],
                                            'Keamanan' => ['bi-shield-check', 'text-info bg-info-subtle'],
                                            'Lingkungan' => ['bi-tree', 'text-success bg-success-subtle'],
                                            default => ['bi-box-seam', 'text-secondary bg-secondary-subtle'],
                                        };
                                    @endphp
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="p-2 rounded-circle d-flex align-items-center justify-content-center {{ $colorClass }}" style="width:32px; height:32px;">
                                                    <i class="bi {{ $iconClass }}"></i>
                                                </div>
                                                <span class="fw-semibold text-dark">{{ $item->kategori }}</span>
                                            </div>
                                        </td>
                                        <td class="fw-bold text-danger">- Rp {{ number_format($item->jumlah, 0, ',', '.') }}</td>
                                        <td class="text-muted">{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d M Y') }}</td>
                                        <td class="text-muted text-truncate" style="max-width: 180px;" title="{{ $item->deskripsi }}">
                                            {{ $item->deskripsi }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">
                                            <i class="bi bi-inbox fs-3 d-block mb-1"></i>
                                            Belum ada data pengeluaran kas.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Footer Pagination & Count -->
                @if(method_exists($riwayatPengeluaran, 'links') && $riwayatPengeluaran->count() > 0)
                    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center pt-3 border-top mt-3 gap-2" style="font-size:0.8rem;">
                        <span class="text-muted">
                            Menampilkan {{ $riwayatPengeluaran->firstItem() }}-{{ $riwayatPengeluaran->lastItem() }} dari {{ $riwayatPengeluaran->total() }} transaksi
                        </span>
                        <div>
                            {{ $riwayatPengeluaran->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Banner Tips Efisiensi -->
    <div class="row">
        <div class="col-12 col-md-4">
            <div class="card bg-info-subtle border-0 p-3 rounded-4">
                <div class="d-flex flex-column align-items-center text-center">
                    <h6 class="fw-bold text-dark mb-1"><i class="bi bi-lightbulb text-warning me-1"></i> Tips Efisiensi</h6>
                    <p class="text-muted small mb-0" style="font-size:0.75rem;">
                        Pengeluaran listrik umum bulan ini turun 5% dari rata-rata tahunan. Pertahankan penggunaan lampu LED!
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection