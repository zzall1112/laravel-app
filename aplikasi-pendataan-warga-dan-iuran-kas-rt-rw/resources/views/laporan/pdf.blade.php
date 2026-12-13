<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan - {{ $bulan }}/{{ $tahun }}</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #1e3a8a; padding-bottom: 10px; }
        .header h2 { margin: 0; color: #1e3a8a; }
        .header p { margin: 2px 0 0; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; font-weight: bold; text-transform: uppercase; font-size: 10px; }
        .text-right { text-align: right; }
        .badge-masuk { color: #1e3a8a; font-weight: bold; }
        .badge-keluar { color: #dc2626; font-weight: bold; }
        .summary-box { margin-top: 15px; width: 40%; float: right; }
        .summary-box td { font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN KEUANGAN KAS WARGA</h2>
        <p>Periode: Bulan {{ $bulan }} Tahun {{ $tahun }}</p>
    </div>

    <h4>A. Pemasukan Kas</h4>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Kategori/Jenis</th>
                <th>Keterangan</th>
                <th class="text-right">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pemasukan as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ \Carbon\Carbon::parse($item->tanggal_bayar)->format('d/m/Y') }}</td>
                <td>{{ $item->jenis_iuran }}</td>
                <td>{{ $item->keterangan ?? '-' }}</td>
                <td class="text-right badge-masuk">Rp {{ number_format($item->jumlah, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align: center;">Tidak ada data pemasukan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <h4 style="margin-top: 25px;">B. Pengeluaran Kas</h4>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Kategori</th>
                <th>Keterangan</th>
                <th class="text-right">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pengeluaran as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ \Carbon\Carbon::parse($item->tanggal_keluar)->format('d/m/Y') }}</td>
                <td>{{ $item->kategori }}</td>
                <td>{{ $item->keterangan ?? '-' }}</td>
                <td class="text-right badge-keluar">Rp {{ number_format($item->jumlah, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align: center;">Tidak ada data pengeluaran.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Ringkasan Total --}}
    <div style="clear: both; margin-top: 20px;">
        <table class="summary-box">
            <tr>
                <td>Total Pemasukan</td>
                <td class="text-right badge-masuk">Rp {{ number_format($pemasukan->sum('jumlah'), 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Total Pengeluaran</td>
                <td class="text-right badge-keluar">Rp {{ number_format($pengeluaran->sum('jumlah'), 0, ',', '.') }}</td>
            </tr>
            <tr style="background-color: #f8fafc;">
                <td>Saldo Akhir</td>
                <td class="text-right">Rp {{ number_format($pemasukan->sum('jumlah') - $pengeluaran->sum('jumlah'), 0, ',', '.') }}</td>
            </tr>
        </table>
    </div>
</body>
</html>