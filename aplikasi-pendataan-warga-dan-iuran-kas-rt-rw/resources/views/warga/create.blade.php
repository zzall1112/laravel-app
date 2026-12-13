@extends('layouts.app')

@section('content')
<h2 class="fw-bold mb-4">Tambah Data Warga</h2>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <form action="{{ route('warga.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">NIK</label>
                    <input type="text" name="nik" class="form-control @error('nik') is-invalid @enderror" value="{{ old('nik') }}" required maxlength="16" placeholder="Masukkan 16 digit NIK">
                    @error('nik') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" class="form-control @error('nama_lengkap') is-invalid @enderror" value="{{ old('nama_lengkap') }}" required placeholder="Nama lengkap warga">
                    @error('nama_lengkap') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-select @error('jenis_kelamin') is-invalid @enderror" required>
                        <option value="">-- Pilih Jenis Kelamin --</option>
                        <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                    @error('jenis_kelamin') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <!-- Pilihan RT (01, 02, 03) -->
                <div class="col-md-4">
                    <label class="form-label fw-semibold">RT</label>
                    <select name="no_rt" class="form-select @error('no_rt') is-invalid @enderror" required>
                        <option value="">-- Pilih RT --</option>
                        <option value="01" {{ old('no_rt') == '01' ? 'selected' : '' }}>RT 01</option>
                        <option value="02" {{ old('no_rt') == '02' ? 'selected' : '' }}>RT 02</option>
                        <option value="03" {{ old('no_rt') == '03' ? 'selected' : '' }}>RT 03</option>
                    </select>
                    @error('no_rt') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <!-- Pilihan RW (RW 05 Saja) -->
                <div class="col-md-4">
                    <label class="form-label fw-semibold">RW</label>
                    <select name="no_rw" class="form-select @error('no_rw') is-invalid @enderror" required>
                        <option value="05" {{ old('no_rw', '05') == '05' ? 'selected' : '' }}>RW 05</option>
                    </select>
                    @error('no_rw') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-12">
                    <label class="form-label fw-semibold">Alamat</label>
                    <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror" rows="3" required placeholder="Alamat detail jalan / nomor rumah">{{ old('alamat') }}</textarea>
                    @error('alamat') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-12">
                    <label class="form-label fw-semibold">Status Pembayaran Iuran</label>
                    <select name="status_pembayaran" class="form-select @error('status_pembayaran') is-invalid @enderror" required>
                        <option value="Belum Lunas" {{ old('status_pembayaran') == 'Belum Lunas' ? 'selected' : '' }}>Belum Lunas</option>
                        <option value="Lunas" {{ old('status_pembayaran') == 'Lunas' ? 'selected' : '' }}>Lunas</option>
                    </select>
                    @error('status_pembayaran') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4 rounded-3 fw-semibold">Simpan Data</button>
                <a href="{{ route('warga.index') }}" class="btn btn-secondary px-4 rounded-3">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection