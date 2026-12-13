<?php

use App\Http\Controllers\AchievementController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

// Tampilkan halaman utama aplikasi
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('login');
});

// Route Group untuk Guest (Belum Terautentikasi)
Route::middleware(['guest'])->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/lupa-sandi', [PasswordResetController::class, 'requestForm'])->name('password.request');
    Route::post('/lupa-sandi', [PasswordResetController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-sandi/{token}', [PasswordResetController::class, 'resetForm'])->name('password.reset');
    Route::post('/reset-sandi', [PasswordResetController::class, 'reset'])->name('password.update');
});

// Route Group untuk Authenticated Users (Sudah Login)
Route::middleware(['auth', 'admin'])->group(function () {
    // Halaman daftar siswa
    Route::get('/dashboard', [StudentController::class, 'index'])->name('admin.dashboard');
    Route::get('/siswa/export', [StudentController::class, 'export'])->name('students.export');
    Route::post('/siswa/import', [StudentController::class, 'import'])->name('students.import');
    Route::get('/siswa/tambah', [StudentController::class, 'create'])->name('students.create');
    Route::post('/siswa', [StudentController::class, 'store'])->name('students.store');
    Route::get('/siswa/{student}/edit', [StudentController::class, 'edit'])->whereNumber('student')->name('students.edit');
    Route::put('/siswa/{student}', [StudentController::class, 'update'])->whereNumber('student')->name('students.update');
    Route::delete('/siswa/{student}', [StudentController::class, 'destroy'])->whereNumber('student')->name('students.destroy');
    Route::get('/siswa/{student}', [StudentController::class, 'show'])->whereNumber('student')->name('students.show');

    Route::get('/prestasi', [AchievementController::class, 'index'])->name('achievements.index');
    Route::get('/prestasi/export', [AchievementController::class, 'export'])->name('achievements.export');
    Route::get('/prestasi/tambah', [AchievementController::class, 'create'])->name('achievements.create');
    Route::post('/prestasi', [AchievementController::class, 'store'])->name('achievements.store');
    Route::get('/prestasi/{achievement}/edit', [AchievementController::class, 'edit'])->whereNumber('achievement')->name('achievements.edit');
    Route::put('/prestasi/{achievement}', [AchievementController::class, 'update'])->whereNumber('achievement')->name('achievements.update');
    Route::patch('/prestasi/{achievement}/verifikasi', [AchievementController::class, 'review'])->whereNumber('achievement')->name('achievements.review');
    Route::get('/prestasi/{achievement}/sertifikat', [AchievementController::class, 'certificate'])->whereNumber('achievement')->name('achievements.certificate');
    Route::delete('/prestasi/{achievement}', [AchievementController::class, 'destroy'])->whereNumber('achievement')->name('achievements.destroy');

    Route::get('/profil', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil/foto', [ProfileController::class, 'updateAvatar'])->name('profile.avatar.update');
    Route::put('/profil/kata-sandi', [ProfileController::class, 'updatePassword'])->name('profile.password.update');

    // Route Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
