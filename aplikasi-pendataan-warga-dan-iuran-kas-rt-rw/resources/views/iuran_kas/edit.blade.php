@extends('layouts.app')

@section('content')
<div class="container my-4">
    <div class="card shadow-sm">
        <div class="card-header bg-warning text-dark">
            <h5 class="mb-0">Edit Transaksi Iuran Kas</h5>
        </div>
        <div class="card-body">
            
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Terdapat kesalahan pada input Anda:</strong>
                    <ul class="mb-0 mt-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <form action="{{ route('iuran-kas.update', $iuran->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    {{-- Pilih Warga --}}
                    <div class="col-md-6 mb-3">
                        <label for="warga_id" class="form-label">Nama Warga <span class="text-danger">*</span></label>
                        <select name="warga_id" id="warga_id" class="form-select @error('warga_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Warga --</option>
                            @foreach($wargaList as $warga)
                                <option value="{{ $warga->id }}" {{ old('warga_id', $iuran->warga_id) == $warga->id ? 'selected' : '' }}>
                                    {{ $warga->nama_lengkap }}
                                </option>
                            @endforeach
                        </select>
                        @error('warga_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Jenis Transaksi --}}
                    <div class="col-md-6 mb-3">
                        <label for="jenis_iuran" class="form-label">Jenis Transaksi <span class="text-danger">*</span></label>
                        <select name="jenis_iuran" id="jenis_iuran" class="form-select @error('jenis_iuran') is-invalid @enderror" required>
                            <option value="Iuran" {{ old('jenis_iuran', $iuran->jenis_iuran) == 'Iuran' ? 'selected' : '' }}>Iuran</option>
                            <option value="Donasi" {{ old('jenis_iuran', $iuran->jenis_iuran) == 'Donasi' ? 'selected' : '' }}>Donasi</option>
                        </select>
                        @error('jenis_iuran')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    {{-- Jumlah (Rp) --}}
                    <div class="col-md-4 mb-3">
                        <label for="jumlah" class="form-label">Jumlah (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="jumlah" id="jumlah" min="0" step="1000" class="form-control @error('jumlah') is-invalid @enderror" value="{{ old('jumlah', $iuran->jumlah) }}" required>
                        @error('jumlah')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Tanggal Bayar --}}
                    <div class="col-md-4 mb-3">
                        <label for="tanggal_bayar" class="form-label">Tanggal Bayar <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_bayar" id="tanggal_bayar" class="form-control @error('tanggal_bayar') is-invalid @enderror" value="{{ old('tanggal_bayar', \Carbon\Carbon::parse($iuran->tanggal_bayar)->format('Y-m-d')) }}" required>
                        @error('tanggal_bayar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Status Pembayaran --}}
                    <div class="col-md-4 mb-3">
                        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                        <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                            <option value="Lunas" {{ old('status', $iuran->status) == 'Lunas' ? 'selected' : '' }}>Lunas</option>
                            <option value="Pending" {{ old('status', $iuran->status) == 'Pending' ? 'selected' : '' }}>Pending</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    {{-- Keterangan --}}
                    <div class="col-md-12 mb-3">
                        <label for="keterangan" class="form-label">Keterangan</label>
                        <textarea name="keterangan" id="keterangan" rows="2" class="form-control @error('keterangan') is-invalid @enderror">{{ old('keterangan', $iuran->keterangan) }}</textarea>
                        @error('keterangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Tombol Aksi --}}
                <div class="d-flex justify-content-end gap-2 mt-3">
                    <a href="{{ route('iuran-kas.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-warning">Perbarui Transaksi</button>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection