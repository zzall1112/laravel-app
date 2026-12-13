<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\SlipGajiController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Redirect Halaman Utama ke Dashboard
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Route Auth (Login, Register, Logout, Reset Password)
Auth::routes(['reset' => true]);

// Route yang membutuhkan autentikasi (Login)
Route::middleware(['auth'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Fitur Tambahan Slip Gaji (WAJIB DI ATAS Route::resource)
    Route::get('/captcha-refresh', [SlipGajiController::class, 'refreshCaptcha'])->name('slip-gaji.refresh-captcha');
    Route::get('/slip-gaji/{id}/pdf', [SlipGajiController::class, 'cetakPdf'])->name('slip-gaji.pdf');
    Route::post('/slip-gaji/{id}/mark-as-printed', [SlipGajiController::class, 'markAsPrinted'])->name('slip-gaji.mark-printed');

    // Resource Karyawan & Slip Gaji (Ditaruh di bawah)
    Route::resource('karyawan', KaryawanController::class);
    Route::resource('slip-gaji', SlipGajiController::class);
});

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');