@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">
    <div class="mb-4">
        <a href="{{ route('pengumuman.index') }}" class="btn btn-outline-secondary btn-sm fw-semibold rounded-3 mb-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Pengumuman
        </a>
        <h3 class="fw-bold text-dark mb-2">{{ $pengumuman->judul }}</h3>
        <div class="d-flex align-items-center gap-3 text-muted small">
            <span><i class="bi bi-calendar3 me-1"></i> {{ $pengumuman->created_at->translatedFormat('d F Y') }}</span>
            <span><i class="bi bi-tag me-1"></i> {{ $pengumuman->kategori }}</span>
            <span><i class="bi bi-eye me-1"></i> {{ $pengumuman->views }} Kali dilihat</span>
        </div>
    </div>

    <div class="card border-0 rounded-4 shadow-sm bg-white overflow-hidden p-4">
        @if($pengumuman->gambar)
            <img src="{{ asset('storage/' . $pengumuman->gambar) }}" class="img-fluid rounded-4 mb-4 w-100 object-fit-cover" style="max-height: 400px;" alt="{{ $pengumuman->judul }}">
        @endif

        <div class="text-dark leading-relaxed">
            {!! nl2br(e($pengumuman->konten)) !!}
        </div>

        <div class="d-flex gap-2 pt-4 mt-4 border-top">
            <a href="{{ route('pengumuman.edit', $pengumuman->id) }}" class="btn btn-warning btn-sm rounded-3 fw-semibold">
                <i class="bi bi-pencil me-1"></i> Edit Pengumuman
            </a>
            <form action="{{ route('pengumuman.destroy', $pengumuman->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pengumuman ini?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm rounded-3 fw-semibold">
                    <i class="bi bi-trash me-1"></i> Hapus
                </button>
            </form>
        </div>
    </div>
</div>
@endsection