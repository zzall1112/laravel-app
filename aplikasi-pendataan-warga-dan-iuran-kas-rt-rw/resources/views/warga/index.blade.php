@extends('layouts.app')

@section('content')
    <!-- Top Section Header & Button -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Data Warga</h2>
            <p class="text-muted small mb-0">Manajemen informasi kependudukan tingkat RT/RW.</p>
        </div>
        <a href="{{ route('warga.create') }}" class="btn btn-primary px-4 py-2 rounded-3 fw-semibold">
            <i class="bi bi-person-plus-fill me-2"></i> Tambah Warga
        </a>
    </div>

    <!-- Alert Notifikasi -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Filter Bar & Export -->
    <div class="card border-0 shadow-sm rounded-4 p-3 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div class="d-flex flex-wrap gap-2">
                <select class="form-select bg-light border-0 rounded-3 text-secondary" style="width: auto;">
                    <option value="">Semua RT</option>
                    <option value="01">RT 01</option>
                    <option value="02">RT 02</option>
                    <option value="03">RT 03</option>
                </select>

                <select class="form-select bg-light border-0 rounded-3 text-secondary" style="width: auto;">
                    <option value="">Semua RW</option>
                    <option value="05">RW 05</option>
                </select>

                <select class="form-select bg-light border-0 rounded-3 text-secondary" style="width: auto;">
                    <option value="">Status: Semua</option>
                    <option value="Lunas">Lunas</option>
                    <option value="Belum Lunas">Belum Lunas</option>
                </select>
            </div>

            <div>
                <!-- Tombol Export Excel dengan Opsi 2 -->
                <a href="{{ route('warga.export') }}" class="btn btn-success border rounded-3 fw-semibold shadow-sm">
                    <i class="bi bi-file-excel me-1"></i> Export Excel
                </a>
            </div>
        </div>
    </div>

    <!-- Table Card -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-muted small uppercase">
                    <tr>
                        <th class="ps-4 py-3" style="width: 70px;">PROFIL</th>
                        <th class="py-3">INFORMASI PERSONAL</th>
                        <th class="py-3">NO. KK</th>
                        <th class="py-3">GENDER</th>
                        <th class="py-3">KONTAK & ALAMAT</th>
                        <th class="py-3">STATUS</th>
                        <th class="text-center py-3 pe-4">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($wargas as $item)
                        <tr>
                            <!-- Profil Avatar -->
                            <td class="ps-4">
                                <div class="bg-primary-subtle text-primary fw-bold rounded-circle d-flex align-items-center justify-content-center"
                                    style="width: 45px; height: 45px; font-size: 1.1rem;">
                                    {{ strtoupper(substr($item->nama_lengkap, 0, 1)) }}
                                </div>
                            </td>

                            <!-- Informasi Personal -->
                            <td>
                                <div class="fw-bold text-dark">{{ $item->nama_lengkap }}</div>
                                <small class="text-muted d-block" style="font-size: 0.78rem;">NIK: {{ $item->nik }}</small>
                            </td>

                            <!-- No. KK -->
                            <td>
                                <span class="fw-semibold text-secondary">{{ $item->no_kk ?? '3275010022330010' }}</span>
                            </td>

                            <!-- Gender -->
                            <td>
                                <span
                                    class="text-secondary">{{ $item->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                            </td>

                            <!-- Kontak & Alamat -->
                            <td>
                                <small class="fw-semibold text-dark d-block">0812-3456-7890</small>
                                <small class="text-muted" style="font-size: 0.75rem;">RT {{ $item->no_rt }}/{{ $item->no_rw }}
                                    {{ $item->alamat }}</small>
                            </td>

                            <!-- Status Pembayaran -->
                            <td>
                                @if($item->status_pembayaran == 'Lunas')
                                    <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2">Aktif / Lunas</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary rounded-pill px-3 py-2">Tidak Aktif</span>
                                @endif
                            </td>

                            <!-- Aksi -->
                            <td class="text-center pe-4">
                                <div class="d-flex justify-content-center gap-1">
                                    <a href="{{ route('warga.edit', $item->id) }}"
                                        class="btn btn-sm btn-light border rounded-3 text-warning">
                                        <i class="bi bi-pencil-fill"></i>
                                    </a>

                                    <form action="{{ route('warga.destroy', $item->id) }}" method="POST" class="d-inline"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-light border rounded-3 text-danger">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-2 text-secondary"></i>
                                Belum ada data warga yang terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination Info & Links -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <small class="text-muted">Menampilkan {{ $wargas->firstItem() ?? 0 }}-{{ $wargas->lastItem() ?? 0 }} dari
            {{ $wargas->total() ?? 0 }} warga</small>
        <div>
            {{ $wargas->links() }}
        </div>
    </div>
@endsection