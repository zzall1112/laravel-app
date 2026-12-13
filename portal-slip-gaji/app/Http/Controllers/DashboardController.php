<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\SlipGaji;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Ambil data riil dari Database
        $totalKaryawan = Karyawan::count();

        $slipBulanIni = SlipGaji::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        // 2. Data Tabel Slip Gaji (Urut dari Terlama ke Terbaru)
        $recentSlips = SlipGaji::with('karyawan')->oldest()->get();

        // 3. Persentase Status Slip Gaji
        $totalSlips = SlipGaji::count();
        if ($totalSlips > 0) {
            $percentTerbayar = round((SlipGaji::where('status', 'Terbayar')->count() / $totalSlips) * 100);
            $percentProses   = round((SlipGaji::where('status', 'Proses')->count() / $totalSlips) * 100);
            $percentBatal    = round((SlipGaji::where('status', 'Batal')->count() / $totalSlips) * 100);
        } else {
            $percentTerbayar = 0;
            $percentProses   = 0;
            $percentBatal    = 0;
        }

        return view('dashboard', compact(
            'totalKaryawan',
            'slipBulanIni',
            'recentSlips',
            'percentTerbayar',
            'percentProses',
            'percentBatal'
        ));
    }
}