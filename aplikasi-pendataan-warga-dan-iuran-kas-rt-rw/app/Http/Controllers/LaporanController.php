<?php

namespace App\Http\Controllers;

use App\Models\IuranKas;
use App\Models\PengeluaranKas;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LaporanKeuanganExport;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $tahun = $request->input('tahun', date('Y'));
        $bulan = $request->input('bulan', date('m'));
        $kategori = $request->input('kategori', 'semua');

        // 1. Query Pemasukan
        $qPemasukan = IuranKas::where('status', 'Lunas');
        if (!empty($tahun)) {
            $qPemasukan->whereYear('tanggal_bayar', $tahun);
        }
        if (!empty($bulan)) {
            $qPemasukan->whereMonth('tanggal_bayar', $bulan);
        }
        if ($kategori !== 'semua' && !empty($kategori)) {
            $qPemasukan->where('jenis_iuran', $kategori);
        }

        // 2. Query Pengeluaran
        $qPengeluaran = PengeluaranKas::query();
        if (!empty($tahun)) {
            $qPengeluaran->whereYear('tanggal', $tahun);
        }
        if (!empty($bulan)) {
            $qPengeluaran->whereMonth('tanggal', $bulan);
        }
        if ($kategori !== 'semua' && $kategori !== 'iuran' && !empty($kategori)) {
            $qPengeluaran->where('kategori', $kategori);
        }

        // 3. Hitung Ringkasan (Gunakan (float) untuk mencegah warning non-numeric/null)
        $totalPemasukan = (float) ($qPemasukan->sum('jumlah') ?? 0);
        $totalPengeluaran = (float) ($qPengeluaran->sum('jumlah') ?? 0);

        $totalSemuaPemasukan = (float) (IuranKas::where('status', 'Lunas')->sum('jumlah') ?? 0);
        $totalSemuaPengeluaran = (float) (PengeluaranKas::sum('jumlah') ?? 0);
        $saldoAkhir = $totalSemuaPemasukan - $totalSemuaPengeluaran;

        // 4. Ambil data transaksi gabungan secara aman
        $pemasukan = IuranKas::where('status', 'Lunas')
            ->when($tahun, function ($q) use ($tahun) {
                return $q->whereYear('tanggal_bayar', $tahun);
            })
            ->when($bulan, function ($q) use ($bulan) {
                return $q->whereMonth('tanggal_bayar', $bulan);
            })
            ->get()
            ->map(function ($item) {
                return (object) [
                    'id' => $item->id,
                    'tanggal' => $item->tanggal_bayar,
                    'keterangan' => $item->keterangan ?? 'Iuran Kas Warga',
                    'tipe' => 'Pemasukan',
                    'kategori' => $item->jenis_iuran ?? 'Iuran',
                    'jumlah' => $item->jumlah ?? 0,
                ];
            });

        $pengeluaran = PengeluaranKas::query()
            ->when($tahun, function ($q) use ($tahun) {
                return $q->whereYear('tanggal', $tahun);
            })
            ->when($bulan, function ($q) use ($bulan) {
                return $q->whereMonth('tanggal', $bulan);
            })
            ->get()
            ->map(function ($item) {
                return (object) [
                    'id' => $item->id,
                    'tanggal' => $item->tanggal,
                    'keterangan' => $item->keterangan ?? 'Pengeluaran Kas',
                    'tipe' => 'Pengeluaran',
                    'kategori' => $item->kategori ?? 'Pengeluaran',
                    'jumlah' => $item->jumlah ?? 0,
                ];
            });

        // Gabung collection dan urutkan berdasarkan tanggal terbaru
        $transaksi = $pemasukan->concat($pengeluaran)->sortByDesc('tanggal')->take(10)->values();

        // 5. Data Grafik Tren Bulanan
        $chartPemasukan = [];
        for ($m = 1; $m <= 12; $m++) {
            $chartPemasukan[] = (float) (IuranKas::where('status', 'Lunas')
                ->whereYear('tanggal_bayar', $tahun)
                ->whereMonth('tanggal_bayar', $m)
                ->sum('jumlah') ?? 0);
        }

        return view('laporan.index', compact(
            'totalPemasukan',
            'totalPengeluaran',
            'saldoAkhir',
            'transaksi',
            'chartPemasukan',
            'tahun',
            'bulan',
            'kategori'
        ));
    }

    public function exportPdf(Request $request)
    {
        $tahun = $request->input('tahun', date('Y'));
        $bulan = $request->input('bulan', date('m'));

        $pemasukan = IuranKas::where('status', 'Lunas')
            ->whereYear('tanggal_bayar', $tahun)
            ->whereMonth('tanggal_bayar', $bulan)
            ->get();

        $pengeluaran = PengeluaranKas::whereYear('tanggal', $tahun)
            ->whereMonth('tanggal', $bulan)
            ->get();

        $pdf = Pdf::loadView('laporan.pdf', compact('pemasukan', 'pengeluaran', 'tahun', 'bulan'));
        return $pdf->download("Laporan_Keuangan_{$bulan}_{$tahun}.pdf");
    }

    public function exportExcel(Request $request)
    {
        $tahun = $request->input('tahun', date('Y'));
        $bulan = $request->input('bulan', date('m'));

        return Excel::download(new LaporanKeuanganExport($tahun, $bulan), "Laporan_Keuangan_{$bulan}_{$tahun}.xlsx");
    }
}