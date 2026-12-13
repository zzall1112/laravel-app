<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\IuranKas;
use App\Models\PengeluaranKas;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LaporanKeuanganExport;

class LaporanKeuanganController extends Controller
{
    public function index(Request $request)
    {
        $tahun = $request->get('tahun', date('Y'));
        $bulan = $request->get('bulan', date('m'));
        $kategori = $request->get('kategori', 'semua');

        // Query Pemasukan (Iuran Kas)
        $qPemasukan = IuranKas::query();
        if ($tahun) $qPemasukan->whereYear('tanggal_bayar', $tahun);
        if ($bulan) $qPemasukan->whereMonth('tanggal_bayar', $bulan);
        if ($kategori != 'semua') $qPemasukan->where('jenis_iuran', $kategori);

        // Query Pengeluaran
        $qPengeluaran = PengeluaranKas::query();
        if ($tahun) $qPengeluaran->whereYear('tanggal_keluar', $tahun);
        if ($bulan) $qPengeluaran->whereMonth('tanggal_keluar', $bulan);
        if ($kategori != 'semua' && $kategori != 'iuran') {
            $qPengeluaran->where('kategori', $kategori);
        }

        $totalPemasukan = $qPemasukan->sum('jumlah');
        $totalPengeluaran = $qPengeluaran->sum('jumlah');
        $saldoAkhir = $totalPemasukan - $totalPengeluaran;

        // Ambil Transaksi Gabungan untuk Tabel
        $pemasukan = $qPemasukan->selectRaw("id, tanggal_bayar as tanggal, keterangan, 'Pemasukan' as tipe, jenis_iuran as kategori, jumlah, 'Terverifikasi' as status")
            ->get();

        $pengeluaran = $qPengeluaran->selectRaw("id, tanggal_keluar as tanggal, keterangan, 'Pengeluaran' as tipe, kategori, jumlah, 'Terverifikasi' as status")
            ->get();

        $transaksi = $pemasukan->concat($pengeluaran)->sortByDesc('tanggal')->take(10);

        // Data Grafik Tren Bulanan
        $chartPemasukan = [];
        for ($m = 1; $m <= 12; $m++) {
            $chartPemasukan[] = IuranKas::whereYear('tanggal_bayar', $tahun)
                ->whereMonth('tanggal_bayar', $m)
                ->sum('jumlah');
        }

        return view('laporan.index', compact(
            'tahun', 'bulan', 'kategori',
            'totalPemasukan', 'totalPengeluaran', 'saldoAkhir',
            'transaksi', 'chartPemasukan'
        ));
    }

    public function exportPdf(Request $request)
    {
        $tahun = $request->get('tahun', date('Y'));
        $bulan = $request->get('bulan', date('m'));

        $pemasukan = IuranKas::whereYear('tanggal_bayar', $tahun)->whereMonth('tanggal_bayar', $bulan)->get();
        $pengeluaran = PengeluaranKas::whereYear('tanggal_keluar', $tahun)->whereMonth('tanggal_keluar', $bulan)->get();

        $pdf = Pdf::loadView('laporan.pdf', compact('pemasukan', 'pengeluaran', 'tahun', 'bulan'));
        return $pdf->download("Laporan_Keuangan_{$bulan}_{$tahun}.pdf");
    }
}