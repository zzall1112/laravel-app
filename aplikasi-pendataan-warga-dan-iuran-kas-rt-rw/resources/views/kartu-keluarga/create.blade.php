@extends('layouts.app')

@section('content')
<h2 class="fw-bold mb-4">Tambah Kartu Keluarga</h2>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <form action="{{ route('kartu-keluarga.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nomor KK</label>
                    <input type="text" name="nomor_kk" class="form-control @error('nomor_kk') is-invalid @enderror" value="{{ old('nomor_kk') }}" maxlength="16" required placeholder="16 Digit Nomor KK">
                    @error('nomor_kk') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nama Kepala Keluarga</label>
                    <input type="text" name="nama_kepala_keluarga" class="form-control @error('nama_kepala_keluarga') is-invalid @enderror" value="{{ old('nama_kepala_keluarga') }}" required placeholder="Nama Lengkap Kepala Keluarga">
                    @error('nama_kepala_keluarga') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">RT</label>
                    <select name="rt" class="form-select @error('rt') is-invalid @enderror" required>
                        <option value="">-- Pilih RT --</option>
                        <option value="01" {{ old('rt') == '01' ? 'selected' : '' }}>RT 01</option>
                        <option value="02" {{ old('rt') == '02' ? 'selected' : '' }}>RT 02</option>
                        <option value="03" {{ old('rt') == '03' ? 'selected' : '' }}>RT 03</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">RW</label>
                    <select name="rw" class="form-select @error('rw') is-invalid @enderror" required>
                        <option value="05" {{ old('rw', '05') == '05' ? 'selected' : '' }}>RW 05</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Kode Pos</label>
                    <input type="text" name="kode_pos" class="form-control" value="{{ old('kode_pos') }}" placeholder="Kode Pos (Opsional)">
                </div>

                <div class="col-md-12">
                    <label class="form-label fw-semibold">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="3" required placeholder="Alamat Lengkap">{{ old('alamat') }}</textarea>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4 rounded-3 fw-semibold">Simpan KK</button>
                <a href="{{ route('kartu-keluarga.index') }}" class="btn btn-secondary px-4 rounded-3">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection