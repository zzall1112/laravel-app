@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">
    {{-- Header --}}
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Edit Pengumuman</h4>
            <p class="text-muted small mb-0">Perbarui informasi pengumuman yang sudah dipublikasikan.</p>
        </div>
        <a href="{{ route('pengumuman.index') }}" class="btn btn-outline-secondary fw-semibold px-3 py-2 rounded-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    {{-- Form Card --}}
    <div class="card border-0 rounded-4 shadow-sm bg-white p-4">
        <form action="{{ route('pengumuman.update', $pengumuman->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-4">
                {{-- Judul Pengumuman --}}
                <div class="col-12">
                    <label for="judul" class="form-label fw-bold text-dark small">Judul Pengumuman <span class="text-danger">*</span></label>
                    <input type="text" name="judul" id="judul" class="form-control rounded-3 @error('judul') is-invalid @enderror" value="{{ old('judul', $pengumuman->judul) }}" required>
                    @error('judul')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Kategori & Status --}}
                <div class="col-md-6">
                    <label for="kategori" class="form-label fw-bold text-dark small">Kategori <span class="text-danger">*</span></label>
                    <select name="kategori" id="kategori" class="form-select rounded-3 @error('kategori') is-invalid @enderror" required>
                        <option value="Kegiatan Warga" {{ old('kategori', $pengumuman->kategori) == 'Kegiatan Warga' ? 'selected' : '' }}>Kegiatan Warga</option>
                        <option value="Darurat / Mendesak" {{ old('kategori', $pengumuman->kategori) == 'Darurat / Mendesak' ? 'selected' : '' }}>Darurat / Mendesak</option>
                        <option value="Administrasi" {{ old('kategori', $pengumuman->kategori) == 'Administrasi' ? 'selected' : '' }}>Administrasi</option>
                        <option value="Informasi" {{ old('kategori', $pengumuman->kategori) == 'Informasi' ? 'selected' : '' }}>Informasi</option>
                    </select>
                    @error('kategori')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="status" class="form-label fw-bold text-dark small">Status Publikasi <span class="text-danger">*</span></label>
                    <select name="status" id="status" class="form-select rounded-3 @error('status') is-invalid @enderror" required>
                        <option value="Aktif" {{ old('status', $pengumuman->status) == 'Aktif' ? 'selected' : '' }}>Aktif (Publikasikan)</option>
                        <option value="Draft" {{ old('status', $pengumuman->status) == 'Draft' ? 'selected' : '' }}>Draft (Simpan Sementara)</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Gambar --}}
                <div class="col-12">
                    <label for="gambar" class="form-label fw-bold text-dark small">Gambar / Banner</label>
                    
                    @if($pengumuman->gambar)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $pengumuman->gambar) }}" alt="Gambar Pengumuman" class="img-thumbnail rounded-3" style="max-height: 150px;">
                        </div>
                    @endif

                    <input type="file" name="gambar" id="gambar" class="form-control rounded-3 @error('gambar') is-invalid @enderror" accept="image/*">
                    <span class="text-muted small">Pilih gambar baru jika ingin mengganti gambar lama (Maksimal 2MB).</span>
                    @error('gambar')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Konten / Isi --}}
                <div class="col-12">
                    <label for="konten" class="form-label fw-bold text-dark small">Isi Pengumuman <span class="text-danger">*</span></label>
                    <textarea name="konten" id="konten" rows="6" class="form-control rounded-3 @error('konten') is-invalid @enderror" required>{{ old('konten', $pengumuman->konten) }}</textarea>
                    @error('konten')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Checkbox Pengumuman Utama --}}
                <div class="col-12">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_utama" id="is_utama" value="1" {{ old('is_utama', $pengumuman->is_utama) ? 'checked' : '' }}>
                        <label class="form-check-label text-dark small fw-semibold" for="is_utama">
                            Jadikan sebagai Pengumuman Utama (Featured Card di Atas)
                        </label>
                    </div>
                </div>

                {{-- Button Group --}}
                <div class="col-12 d-flex justify-content-end gap-2 pt-3 border-top">
                    <a href="{{ route('pengumuman.index') }}" class="btn btn-light px-4 rounded-3 fw-semibold">Batal</a>
                    <button type="submit" class="btn btn-primary px-4 rounded-3 fw-semibold" style="background-color: #1e3a8a; border-color: #1e3a8a;">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection