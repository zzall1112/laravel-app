<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\WargaController;
use App\Http\Controllers\KartuKeluargaController;
use App\Http\Controllers\IuranKasController;
use App\Http\Controllers\PengeluaranKasController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ==============================
// Root
// ==============================
Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::get('/home', function () {
    return redirect('/');
});

// ==============================
// Guest Routes (Pengunjung Belum Login)
// ==============================
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])
        ->name('password.request');

    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])
        ->name('password.email');

    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])
        ->name('password.reset');

    Route::post('/reset-password', [ResetPasswordController::class, 'reset'])
        ->name('password.update');
});

// ==============================
// Auth Routes (Pengguna Sudah Login)
// ==============================
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ==========================
    // Data Warga
    // ==========================
    Route::get('/warga/export', [WargaController::class, 'export'])
        ->name('warga.export');

    Route::resource('warga', WargaController::class);

    // ==========================
    // Kartu Keluarga
    // ==========================
    Route::resource('kartu-keluarga', KartuKeluargaController::class)
        ->except(['edit', 'update']);

    Route::post('/kartu-keluarga/{id}/add-anggota', [KartuKeluargaController::class, 'addAnggota'])
        ->name('kartu-keluarga.addAnggota');

    Route::delete('/kartu-keluarga/remove-anggota/{warga_id}', [KartuKeluargaController::class, 'removeAnggota'])
        ->name('kartu-keluarga.removeAnggota');

    // ==========================
    // Iuran Kas
    // ==========================
    Route::get('/iuran-kas/export', [IuranKasController::class, 'export'])
        ->name('iuran-kas.export');

    Route::resource('iuran-kas', IuranKasController::class);

    // ==========================
    // Pengeluaran Kas
    // ==========================
    Route::get('/pengeluaran-kas/export', [PengeluaranKasController::class, 'export'])
        ->name('pengeluaran-kas.export');

    Route::resource('pengeluaran-kas', PengeluaranKasController::class);

    // ==========================
    // Laporan
    // ==========================
    Route::get('/laporan', [LaporanController::class, 'index'])
        ->name('laporan.index');

    Route::get('/laporan/export/pdf', [LaporanController::class, 'exportPdf'])
        ->name('laporan.export.pdf');

    Route::get('/laporan/export/excel', [LaporanController::class, 'exportExcel'])
        ->name('laporan.export.excel');

    // ==========================
    // Pengumuman
    // ==========================
    Route::resource('pengumuman', PengumumanController::class);

    // ==========================
    // Pengaturan Profil (Self Service)
    // ==========================
    Route::get('/pengaturan', [ProfileController::class, 'index'])
        ->name('pengaturan.index');

    Route::patch('/pengaturan/avatar', [ProfileController::class, 'updateAvatar'])
        ->name('profile.avatar.update');

    Route::patch('/pengaturan/profile', [ProfileController::class, 'updateProfile'])
        ->name('profile.update');

    Route::put('/pengaturan/password', [ProfileController::class, 'updatePassword'])
        ->name('profile.password.update');

    Route::post('/pengaturan/preference', [ProfileController::class, 'updatePreference'])
        ->name('profile.preference.update');

    Route::delete('/pengaturan/deactivate', [ProfileController::class, 'destroy'])
        ->name('profile.deactivate');

    // ==========================
    // Reset Password Langsung via Web (Admin Mode)
    // ==========================
    Route::put('/users/{id}/reset-password', [ProfileController::class, 'adminResetPassword'])
        ->name('users.reset-password');
});