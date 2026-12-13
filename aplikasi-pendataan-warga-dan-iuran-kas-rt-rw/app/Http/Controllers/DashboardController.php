<?php

namespace App\Http\Controllers;

use App\Models\IuranKas;
use App\Models\PengeluaranKas;
use App\Models\Warga;
use App\Models\KartuKeluarga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Statistik Utama
        $totalWarga = Warga::count();
        $totalKK = KartuKeluarga::count();

        $iuranBulanIniRaw = IuranKas::whereMonth('tanggal_bayar', now()->month)
            ->whereYear('tanggal_bayar', now()->year)
            ->sum('jumlah');

        $iuranBulanIni = 'Rp ' . number_format($iuranBulanIniRaw, 0, ',', '.');

        // Menghitung Saldo Bersih (Total Pemasukan - Total Pengeluaran)
        $totalPemasukanKas = IuranKas::sum('jumlah');
        $totalPengeluaranKas = class_exists(PengeluaranKas::class) ? PengeluaranKas::sum('jumlah') : 0;
        $saldoKas = 'Rp ' . number_format($totalPemasukanKas - $totalPengeluaranKas, 0, ',', '.');

        // 2. Pembayaran Terbaru
        $pembayaranTerbaru = IuranKas::with('warga')
            ->latest('tanggal_bayar')
            ->take(10)
            ->get();

        // Reminder Tunggakan
        $reminderTunggakan = collect();

        // 3. Data Chart Real Dari Database (Tahun Berjalan)
        $tahun = now()->year;
        $chartLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        // Inisialisasi array 12 bulan dengan nilai default 0
        $dataPemasukan = array_fill(0, 12, 0);
        $dataPengeluaran = array_fill(0, 12, 0);

        // --- Query Pemasukan Real dari Database ---
        $pemasukanPerBulan = IuranKas::select(
                DB::raw('MONTH(tanggal_bayar) as bulan'),
                DB::raw('SUM(jumlah) as total')
            )
            ->whereYear('tanggal_bayar', $tahun)
            ->groupBy(DB::raw('MONTH(tanggal_bayar)'))
            ->pluck('total', 'bulan');

        // Pemetaan presisi ke indeks 0 - 11
        foreach ($pemasukanPerBulan as $bulan => $total) {
            $index = ((int) $bulan) - 1;
            if (isset($dataPemasukan[$index])) {
                $dataPemasukan[$index] = (int) $total;
            }
        }

        // --- Query Pengeluaran Real dari Database ---
        if (class_exists(PengeluaranKas::class)) {
            $tabelPengeluaran = (new PengeluaranKas)->getTable();
            $kolomTanggal = Schema::hasColumn($tabelPengeluaran, 'tanggal') ? 'tanggal' : 
                           (Schema::hasColumn($tabelPengeluaran, 'tanggal_pengeluaran') ? 'tanggal_pengeluaran' : 'created_at');

            $pengeluaranPerBulan = PengeluaranKas::select(
                    DB::raw("MONTH({$kolomTanggal}) as bulan"),
                    DB::raw('SUM(jumlah) as total')
                )
                ->whereYear($kolomTanggal, $tahun)
                ->groupBy(DB::raw("MONTH({$kolomTanggal})"))
                ->pluck('total', 'bulan');

            foreach ($pengeluaranPerBulan as $bulan => $total) {
                $index = ((int) $bulan) - 1;
                if (isset($dataPengeluaran[$index])) {
                    $dataPengeluaran[$index] = (int) $total;
                }
            }
        } 

        return view('dashboard.index', compact(
            'totalWarga',
            'totalKK',
            'iuranBulanIniRaw',
            'iuranBulanIni',
            'saldoKas',
            'pembayaranTerbaru',
            'reminderTunggakan',
            'chartLabels',
            'dataPemasukan',
            'dataPengeluaran'
        ));
    }
}