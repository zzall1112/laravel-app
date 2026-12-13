@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">

    {{-- Notifikasi Sukses --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Header Section --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h4 class="fw-bold text-dark mb-1">Pengumuman Warga</h4>
            <p class="text-muted small mb-0">Kelola informasi terkini untuk seluruh warga RT/RW 05 secara transparan dan terpusat.</p>
        </div>
        <div>
            <a href="{{ route('pengumuman.create') }}" class="btn btn-primary fw-semibold px-4 py-2 rounded-3 shadow-sm d-inline-flex align-items-center gap-2" style="background-color: #1e3a8a; border-color: #1e3a8a;">
                <i class="bi bi-plus-lg"></i>
                Tambah Pengumuman
            </a>
        </div>
    </div>

    {{-- Cards Summary Dinamis (Diubah menjadi col-md-6 agar pas sisa 2 card) --}}
    <div class="row g-3 mb-4">
        <!-- Total Aktif -->
        <div class="col-md-6">
            <div class="card border-0 rounded-4 shadow-sm p-3 bg-white">
                <div class="d-flex align-items-center gap-3">
                    <div class="p-3 bg-primary-subtle text-primary rounded-3">
                        <i class="bi bi-megaphone-fill fs-5"></i>
                    </div>
                    <div>
                        <span class="text-muted small fw-medium d-block">Total Aktif</span>
                        <h4 class="fw-bold text-dark mb-0">{{ $totalAktif }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Tayangan -->
        <div class="col-md-6">
            <div class="card border-0 rounded-4 shadow-sm p-3 bg-white">
                <div class="d-flex align-items-center gap-3">
                    <div class="p-3 bg-primary-subtle text-primary rounded-3">
                        <i class="bi bi-eye-fill fs-5"></i>
                    </div>
                    <div>
                        <span class="text-muted small fw-medium d-block">Total Tayangan</span>
                        <h4 class="fw-bold text-dark mb-0">{{ number_format($totalTayangan, 0, ',', '.') }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Content Grid --}}
    <div class="row g-4">
        
        {{-- Left Column: List Pengumuman --}}
        <div class="col-lg-8">
            <div class="d-flex flex-column gap-4">
                
                {{-- Featured Card (Pengumuman Utama / Terbaru) --}}
                @if($pengumumanUtama)
                    <div class="card border-0 rounded-4 shadow-sm overflow-hidden bg-white">
                        <div class="row g-0">
                            <div class="col-md-5">
                                @if($pengumumanUtama->gambar)
                                    <img src="{{ asset('storage/' . $pengumumanUtama->gambar) }}" alt="{{ $pengumumanUtama->judul }}" class="img-fluid h-100 object-fit-cover w-100" style="min-height: 200px;">
                                @else
                                    <img src="https://images.unsplash.com/photo-1517457373958-b7bdd4587205?q=80&w=800" alt="Pengumuman" class="img-fluid h-100 object-fit-cover w-100" style="min-height: 200px;">
                                @endif
                            </div>
                            <div class="col-md-7 p-4 d-flex flex-column justify-content-between">
                                <div>
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <span class="badge bg-primary-subtle text-primary fw-bold text-uppercase px-2 py-1" style="font-size: 0.65rem;">{{ $pengumumanUtama->kategori }}</span>
                                        <span class="text-muted small" style="font-size: 0.75rem;">{{ $pengumumanUtama->created_at->translatedFormat('d M Y') }}</span>
                                    </div>
                                    <h5 class="fw-bold text-dark mb-2 leading-snug">{{ $pengumumanUtama->judul }}</h5>
                                    <p class="text-muted small mb-0 text-truncate-3">{{ Str::limit(strip_tags($pengumumanUtama->konten), 120) }}</p>
                                </div>

                                <div class="d-flex align-items-center justify-content-between pt-3 mt-3 border-top">
                                    <div class="d-flex align-items-center gap-3 small">
                                        <a href="{{ route('pengumuman.edit', $pengumumanUtama->id) }}" class="text-decoration-none text-secondary fw-semibold small">
                                            <i class="bi bi-pencil me-1"></i> Edit
                                        </a>
                                        
                                        <form action="{{ route('pengumuman.destroy', $pengumumanUtama->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengumuman ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-link p-0 text-decoration-none text-danger fw-semibold small shadow-none">
                                                <i class="bi bi-trash me-1"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                    <a href="{{ route('pengumuman.show', $pengumumanUtama->id) }}" class="btn btn-light btn-sm fw-semibold text-secondary rounded-3 px-3 border-0" style="background-color: #f1f5f9;">Detail Selengkapnya</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="alert alert-info text-center rounded-4 border-0 shadow-sm p-4">
                        Belum ada pengumuman aktif saat ini.
                    </div>
                @endif

                {{-- Grid Card Pengumuman Lainnya --}}
                <div class="row g-3">
                    @forelse($pengumumanLain as $item)
                        <div class="col-md-6">
                            <div class="card border-0 rounded-4 shadow-sm p-4 bg-white h-100 d-flex flex-column justify-content-between">
                                <div>
                                    <span class="text-muted small d-block mb-2" style="font-size: 0.75rem;">{{ $item->created_at->translatedFormat('d M Y') }}</span>
                                    <h6 class="fw-bold text-dark mb-2">{{ $item->judul }}</h6>
                                    <p class="text-muted small mb-0 text-truncate-2">{{ Str::limit(strip_tags($item->konten), 80) }}</p>
                                </div>
                                <div class="d-flex align-items-center justify-content-between pt-3 mt-3 border-top">
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('pengumuman.edit', $item->id) }}" class="text-muted"><i class="bi bi-pencil"></i></a>
                                        
                                        <form action="{{ route('pengumuman.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-link text-danger p-0 border-0 shadow-none"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                    <span class="badge bg-info-subtle text-info fw-bold text-uppercase px-2 py-1" style="font-size: 0.65rem;">{{ $item->kategori }}</span>
                                </div>
                            </div>
                        </div>
                    @empty
                        @if($pengumumanUtama)
                            <div class="col-12 text-center text-muted small py-2">Tidak ada pengumuman tambahan lainnya.</div>
                        @endif
                    @endforelse
                </div>

                {{-- Pagination / Muat Pengumuman --}}
                <div class="d-flex justify-content-center pt-2">
                    {{ $pengumumanLain->links() }}
                </div>

            </div>
        </div>

        {{-- Right Column: Filter --}}
        <div class="col-lg-4">
            <div class="d-flex flex-column gap-4">
                
                <!-- Filter Kategori Form -->
                <div class="card border-0 rounded-4 shadow-sm p-4 bg-white">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <i class="bi bi-funnel text-secondary"></i>
                        <h6 class="fw-bold text-dark mb-0">Filter Kategori</h6>
                    </div>

                    <form action="{{ route('pengumuman.index') }}" method="GET" id="filterForm">
                        <div class="d-flex flex-column gap-2">
                            @php
                                $selectedKategori = (array) request('kategori', []);
                            @endphp

                            <label class="d-flex align-items-center justify-content-between small fw-medium text-dark cursor-pointer py-1">
                                <div class="d-flex align-items-center gap-2">
                                    <input type="checkbox" name="kategori[]" value="Kegiatan Warga" class="form-check-input mt-0" onchange="document.getElementById('filterForm').submit()" {{ in_array('Kegiatan Warga', $selectedKategori) ? 'checked' : '' }}>
                                    <span>Kegiatan Warga</span>
                                </div>
                            </label>

                            <label class="d-flex align-items-center justify-content-between small fw-medium text-dark cursor-pointer py-1">
                                <div class="d-flex align-items-center gap-2">
                                    <input type="checkbox" name="kategori[]" value="Administrasi" class="form-check-input mt-0" onchange="document.getElementById('filterForm').submit()" {{ in_array('Administrasi', $selectedKategori) ? 'checked' : '' }}>
                                    <span>Administrasi</span>
                                </div>
                            </label>

                            @if(request('kategori'))
                                <a href="{{ route('pengumuman.index') }}" class="btn btn-sm btn-link text-danger p-0 mt-2 text-decoration-none text-start">Reset Filter</a>
                            @endif
                        </div>
                    </form>
                </div>

                <!-- Banner Penyusunan Rencana -->
                <div class="card border-0 rounded-4 shadow-sm p-4 text-white" style="background-color: #1e3a8a;">
                    <h6 class="fw-bold mb-2">Penyusunan Rencana</h6>
                    <p class="small mb-0 text-white-50 leading-relaxed" style="font-size: 0.8rem;">Pastikan setiap pengumuman sudah divalidasi oleh Ketua RT sebelum dipublikasikan.</p>
                </div>

            </div>
        </div>

    </div>
</div>

<style>
    .cursor-pointer { cursor: pointer; }
    .text-truncate-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .text-truncate-3 {
        display: -webkit-box;
        -webkit-line-clamp: 3;
        line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .hover-bg-gray:hover { background-color: #e2e8f0 !important; }
    .style-label { font-size: 0.7rem; letter-spacing: 0.5px; }
</style>
@endsection