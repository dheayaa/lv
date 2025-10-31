<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Beranda;
use App\Http\Controllers\DataDiri;
use App\Http\Controllers\AktivitasController;
use App\Http\Controllers\Kontak;

// =========================
// ADMIN
// =========================
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;

// =========================
// ROUTE HALAMAN UTAMA
// =========================
Route::get('/', function () {
    return view('beranda');
})->name('beranda');

// =========================
// ROUTE ADMIN
// =========================
Route::prefix('admin')->name('admin.')->group(function () {
    // --- Login & Logout ---
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // --- Dashboard (hanya admin login yang bisa akses) ---
    Route::middleware(['auth', 'is_admin'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    });
});

// =========================
// ROUTE DATA DIRI
// =========================
Route::get('/datadiri', [DataDiri::class, 'index'])->name('datadiri');

// =========================
// ROUTE AKTIVITAS
// =========================
Route::resource('aktivitas', AktivitasController::class)->names([
    'index' => 'aktivitas.index',
    'create' => 'aktivitas.create',
    'store' => 'aktivitas.store',
    'edit' => 'aktivitas.edit',
    'update' => 'aktivitas.update',
    'destroy' => 'aktivitas.destroy',
]);

// =========================
// ROUTE KONTAK
// =========================
Route::get('/kontak', [Kontak::class, 'index'])->name('kontak');
Route::post('/kontak/kirim', [Kontak::class, 'kirim'])->name('kontak.kirim');
