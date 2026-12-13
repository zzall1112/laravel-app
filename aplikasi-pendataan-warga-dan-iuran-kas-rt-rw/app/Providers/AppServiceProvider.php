<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\KartuKeluarga;
use App\Models\IuranKas;
use App\Models\Warga;
use Carbon\Carbon;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Membagikan data notifikasi dinamis ke seluruh view Blade
        View::composer('*', function ($view) {
            $bulanIni = Carbon::now()->month;
            $tahunIni = Carbon::now()->year;

            // 1. Ambil warga_id yang SUDAH bayar iuran bulan ini
            $wargaSudahBayarIds = IuranKas::where('periode_bulan', $bulanIni)
                ->where('periode_tahun', $tahunIni)
                ->pluck('warga_id')
                ->toArray();

            // 2. Cari ID Kartu Keluarga dari warga-warga yang sudah bayar tersebut
            // (Sesuaikan 'kartu_keluarga_id' jika nama kolom FK di tabel warga berbeda)
            $kkSudahBayarIds = Warga::whereIn('id', $wargaSudahBayarIds)
                ->pluck('kartu_keluarga_id') 
                ->filter()
                ->toArray();

            // 3. Hitung Kartu Keluarga yang BELUM bayar bulan ini
            $notifTunggakanCount = KartuKeluarga::whereNotIn('id', $kkSudahBayarIds)->count();

            // 4. Ambil 1 transaksi iuran masuk paling terbaru
            $pemasukanTerbaru = IuranKas::latest()->first();

            // 5. Hitung total badge notifikasi aktif
            $unreadCount = ($notifTunggakanCount > 0 ? 1 : 0) + ($pemasukanTerbaru ? 1 : 0);

            // Passing variabel ke Blade
            $view->with('notifTunggakanCount', $notifTunggakanCount)
                ->with('notifPemasukan', $pemasukanTerbaru)
                ->with('notifUnreadCount', $unreadCount);
        });
    }
}