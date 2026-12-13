<?php

namespace App\Http\Controllers;

use App\Models\PengeluaranKas;
use App\Models\IuranKas;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PengeluaranKasController extends Controller
{
    public function index(Request $request)
    {
        // 1. Ambil input filter 'bulan' (format YYYY-MM dari <input type="month">)
        $filterBulan = $request->input('bulan', date('Y-m'));
        $filterKategori = $request->input('kategori');
        $sort = $request->input('sort', 'terbaru');

        // Buat rentang tanggal awal dan akhir bulan secara presisi
        $startDate = Carbon::parse($filterBulan)->startOfMonth();
        $endDate   = Carbon::parse($filterBulan)->endOfMonth();

        // 2. Total Pemasukan Bulan Ini (Murni 0 jika belum ada data)
        $totalPemasukan = IuranKas::where('status', 'Lunas')
            ->whereBetween('tanggal_bayar', [$startDate, $endDate])
            ->sum('jumlah') ?? 0;

        // 3. Total Pengeluaran Bulan Ini (Murni 0 jika belum ada data)
        $totalPengeluaran = PengeluaranKas::whereBetween('tanggal', [$startDate, $endDate])
            ->sum('jumlah') ?? 0;

        // 4. Saldo Kas Akumulasi Keseluruhan (All-time)
        $saldoKas = IuranKas::where('status', 'Lunas')->sum('jumlah') - PengeluaranKas::sum('jumlah');

        // 5. Query Riwayat Pengeluaran Kas dengan Filter & Sorting
        $query = PengeluaranKas::query();

        // Filter Rentang Tanggal Bulan yang Dipilih
        $query->whereBetween('tanggal', [$startDate, $endDate]);

        // Filter Kategori (Jika dipilih)
        if (!empty($filterKategori)) {
            $query->where('kategori', $filterKategori);
        }

        // Handling Urutkan Data (Sorting)
        match ($sort) {
            'terlama' => $query->orderBy('tanggal', 'asc'),
            'nominal_tertinggi' => $query->orderBy('jumlah', 'desc'),
            default => $query->orderBy('tanggal', 'desc'),
        };

        $riwayatPengeluaran = $query->paginate(5)->appends($request->all());

        return view('pengeluaran_kas.index', compact(
            'saldoKas',
            'totalPemasukan',
            'totalPengeluaran',
            'riwayatPengeluaran',
            'filterBulan'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kategori'  => 'required|string',
            'jumlah'    => 'required|numeric|min:1',
            'tanggal'   => 'required|date',
            'deskripsi' => 'required|string|max:255',
        ]);

        PengeluaranKas::create($validated);

        return redirect()->route('pengeluaran-kas.index')
            ->with('success', 'Pengeluaran kas berhasil dicatat!');
    }

    public function export(Request $request)
    {
        $filterBulan = $request->input('bulan', date('Y-m'));
        $filterKategori = $request->input('kategori');

        $startDate = Carbon::parse($filterBulan)->startOfMonth();
        $endDate   = Carbon::parse($filterBulan)->endOfMonth();

        $fileName = "laporan-pengeluaran-kas-{$filterBulan}.csv";

        $query = PengeluaranKas::whereBetween('tanggal', [$startDate, $endDate]);

        if (!empty($filterKategori)) {
            $query->where('kategori', $filterKategori);
        }

        $pengeluaran = $query->latest('tanggal')->get();

        $headers = [
            "Content-Type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=\"$fileName\"",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['NO', 'KATEGORI', 'JUMLAH (RP)', 'TANGGAL', 'DESKRIPSI / KEPERLUAN'];

        $callback = function() use ($pengeluaran, $columns) {
            $file = fopen('php://output', 'w');
            fputs($file, "\xEF\xBB\xBF");
            fputcsv($file, $columns);

            foreach ($pengeluaran as $index => $item) {
                fputcsv($file, [
                    $index + 1,
                    $item->kategori,
                    $item->jumlah,
                    Carbon::parse($item->tanggal)->format('d-m-Y'),
                    $item->deskripsi,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}