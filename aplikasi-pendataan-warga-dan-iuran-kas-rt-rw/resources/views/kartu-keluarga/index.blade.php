@extends('layouts.app')

@section('content')
<!-- Header Page -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Kartu Keluarga</h2>
        <p class="text-muted small mb-0">Manajemen data kependudukan per satuan keluarga di lingkungan warga.</p>
    </div>
    <a href="{{ route('kartu-keluarga.create') }}" class="btn btn-primary px-4 py-2 rounded-3 fw-semibold">
        <i class="bi bi-plus-lg me-2"></i> Tambah Kartu Keluarga
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<!-- Stat Cards Top Row (Dinamis dari Database) -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 border-start border-4 border-primary">
            <small class="text-muted fw-semibold">Total KK</small>
            <h3 class="fw-bold text-dark mb-0 mt-1">{{ $kartuKeluarga->total() }}</h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 border-start border-4 border-dark">
            <small class="text-muted fw-semibold">Total Terdaftar</small>
            <h3 class="fw-bold text-dark mb-0 mt-1">{{ \App\Models\Warga::count() }}</h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 border-start border-4 border-danger">
            <small class="text-muted fw-semibold">Belum Punya KK</small>
            <h3 class="fw-bold text-dark mb-0 mt-1">{{ \App\Models\Warga::whereNull('kartu_keluarga_id')->count() }}</h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 border-start border-4 border-warning">
            <small class="text-muted fw-semibold">Wilayah</small>
            <h3 class="fw-bold text-dark mb-0 mt-1">RW 05</h3>
        </div>
    </div>
</div>

<!-- Grid Cards Kartu Keluarga -->
<div class="row g-4">
    @forelse($kartuKeluarga as $kk)
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                <div class="bg-primary" style="height: 4px;"></div>
                
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <!-- Info Kepala Keluarga & Icon -->
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <small class="text-primary fw-bold font-monospace d-block mb-1" style="font-size: 0.75rem;">
                                    NO. KK: {{ $kk->nomor_kk }}
                                </small>
                                <h5 class="fw-bold text-dark mb-0">{{ $kk->nama_kepala_keluarga }}</h5>
                                <small class="text-muted">Kepala Keluarga</small>
                            </div>
                            <div class="bg-primary-subtle text-primary p-2 rounded-3">
                                <i class="bi bi-diagram-3 fs-5"></i>
                            </div>
                        </div>

                        <!-- Inner Box Anggota Keluarga -->
                        <div class="bg-light p-3 rounded-3 mb-3 d-flex align-items-center gap-3">
                            <div class="text-secondary fs-4">
                                <i class="bi bi-people-fill"></i>
                            </div>
                            <div>
                                <div class="fw-bold text-dark mb-0">{{ $kk->anggota->count() }} Anggota Terdaftar</div>
                                <small class="text-muted" style="font-size: 0.75rem;">Terhubung dengan database warga</small>
                            </div>
                        </div>

                        <!-- Alamat & RT/RW -->
                        <div class="d-flex justify-content-between align-items-center small mb-2">
                            <span class="text-muted">Wilayah:</span>
                            <span class="fw-semibold text-dark">RT {{ $kk->rt }} / RW {{ $kk->rw }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center small mb-3">
                            <span class="text-muted">Alamat:</span>
                            <span class="fw-semibold text-dark text-truncate ms-2" style="max-width: 200px;">{{ $kk->alamat }}</span>
                        </div>
                    </div>

                    <!-- Button Actions -->
                    <div class="d-flex gap-2 mt-2">
                        <a href="{{ route('kartu-keluarga.show', $kk->id) }}" class="btn btn-light w-100 rounded-3 text-primary border fw-semibold">
                            Detail Anggota Keluarga <i class="bi bi-chevron-right ms-1"></i>
                        </a>
                        <form action="{{ route('kartu-keluarga.destroy', $kk->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus KK ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-light text-danger border rounded-3 px-3">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4 p-5 text-center">
                <i class="bi bi-card-heading text-muted display-4 mb-3"></i>
                <h5 class="fw-bold text-secondary mb-1">Belum Ada Data Kartu Keluarga</h5>
                <p class="text-muted small">Klik tombol "Tambah Kartu Keluarga" untuk memasukkan data baru.</p>
            </div>
        </div>
    @endforelse
</div>

<!-- Pagination Link -->
<div class="mt-4">
    {{ $kartuKeluarga->links() }}
</div>
@endsection