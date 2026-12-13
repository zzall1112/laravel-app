@extends('layouts.app') {{-- Sesuaikan dengan nama file master layout kamu --}}

@section('content')
<div class="container my-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Detail Transaksi Iuran Kas</h5>
            <a href="{{ route('iuran-kas.index') }}" class="btn btn-light btn-sm">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <tbody>
                        <tr>
                            <th class="bg-light" style="width: 30%;">ID Transaksi</th>
                            <td>#{{ $iuran->id }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Nama Warga</th>
                            <td>
                                <strong>{{ $iuran->warga->nama_lengkap ?? 'Warga Tidak Ditemukan' }}</strong>
                            </td>
                        </tr>
                        <tr>
                            <th class="bg-light">Jenis Iuran</th>
                            <td>{{ $iuran->jenis_iuran }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Jumlah Pembayaran</th>
                            <td class="fs-5 fw-bold text-success">
                                Rp {{ number_format($iuran->jumlah, 0, ',', '.') }}
                            </td>
                        </tr>
                        <tr>
                            <th class="bg-light">Tanggal Bayar</th>
                            <td>{{ \Carbon\Carbon::parse($iuran->tanggal_bayar)->translatedFormat('d F Y') }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Status</th>
                            <td>
                                @if(strtolower($iuran->status) === 'lunas')
                                    <span class="badge bg-success">Lunas</span>
                                @else
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th class="bg-light">Keterangan</th>
                            <td>{{ $iuran->keterangan ?? '-' }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            {{-- Tombol Aksi --}}
            <div class="d-flex justify-content-end gap-2 mt-3">
                <a href="{{ route('iuran-kas.edit', $iuran->id) }}" class="btn btn-warning">
                    Edit Data
                </a>
                <form action="{{ route('iuran-kas.destroy', $iuran->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection