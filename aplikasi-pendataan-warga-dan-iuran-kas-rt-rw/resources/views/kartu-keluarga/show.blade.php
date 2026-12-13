@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Detail Kartu Keluarga</h2>
        <p class="text-muted small mb-0">No. KK: <span class="fw-bold text-dark">{{ $kk->nomor_kk }}</span> | Kepala Keluarga: <span class="fw-bold text-primary">{{ $kk->nama_kepala_keluarga }}</span></p>
    </div>
    <a href="{{ route('kartu-keluarga.index') }}" class="btn btn-secondary rounded-3">Kembali</a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Card Form Tambah/Konekkan Data Warga ke KK Ini -->
<div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
    <h5 class="fw-bold mb-3"><i class="bi bi-person-plus-fill me-2 text-primary"></i> Hubungkan Warga ke KK Ini</h5>
    <form action="{{ route('kartu-keluarga.addAnggota', $kk->id) }}" method="POST" class="row g-2">
        @csrf
        <div class="col-md-6">
            <select name="warga_id" class="form-select" required>
                <option value="">-- Pilih Warga Yang Belum Masuk KK --</option>
                @foreach($wargaTersedia as $w)
                    <option value="{{ $w->id }}">{{ $w->nik }} - {{ $w->nama_lengkap }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <select name="status_hubungan" class="form-select" required>
                <option value="">-- Pilih Status Hubungan --</option>
                <option value="Kepala Keluarga">Kepala Keluarga</option>
                <option value="Istri">Istri</option>
                <option value="Anak">Anak</option>
                <option value="Famili Lain">Famili Lain</option>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100 fw-semibold">Hubungkan</button>
        </div>
    </form>
</div>

<!-- Daftar Anggota Keluarga Terhubung -->
<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-header bg-white py-3">
        <h5 class="fw-bold mb-0">Daftar Anggota Keluarga Terdaftar</h5>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light text-muted small">
                <tr>
                    <th class="ps-4 py-3">NIK</th>
                    <th class="py-3">NAMA LENGKAP</th>
                    <th class="py-3">HUBUNGAN KELUARGA</th>
                    <th class="py-3">GENDER</th>
                    <th class="text-center py-3 pe-4">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kk->anggota as $anggota)
                    <tr>
                        <td class="ps-4 fw-semibold">{{ $anggota->nik }}</td>
                        <td class="fw-bold text-dark">{{ $anggota->nama_lengkap }}</td>
                        <td>
                            <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill">
                                {{ $anggota->status_hubungan ?? 'Anggota' }}
                            </span>
                        </td>
                        <td>{{ $anggota->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                        <td class="text-center pe-4">
                            <form action="{{ route('kartu-keluarga.removeAnggota', $anggota->id) }}" method="POST" onsubmit="return confirm('Keluarkan warga dari KK ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-light border text-danger rounded-3">
                                    <i class="bi bi-x-circle me-1"></i> Lepas
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="bi bi-people fs-1 d-block mb-2 text-secondary"></i>
                            Belum ada anggota warga yang dihubungkan ke Kartu Keluarga ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection