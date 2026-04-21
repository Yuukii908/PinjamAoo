<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\AlatController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengembalianController;

/*
| AUTH
*/
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');

/*
| DASHBOARD
*/
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

/*
| ================= ADMIN =================
*/
Route::middleware(['auth','role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'indexAdmin'])
        ->name('dashboard');

    // 🔥 FIX: HAPUS show()
    Route::resource('kategori', KategoriController::class)->except(['show']);
    Route::resource('alat', AlatController::class)->except(['show']);

    // peminjaman
    Route::get('/peminjaman', [PeminjamanController::class, 'indexAdmin']);

    Route::get('/approve/{id}', [PeminjamanController::class, 'approve'])->name('approve');
    Route::get('/tolak/{id}', [PeminjamanController::class, 'tolak'])->name('tolak');

    // pengembalian
    Route::get('/pengembalian', [PengembalianController::class, 'indexAdmin']);
});

/*
| ================= USER =================
*/
Route::middleware(['auth','role:peminjam'])
    ->prefix('user')
    ->name('user.')
    ->group(function () {

    Route::get('/peminjaman', [PeminjamanController::class, 'indexUser'])
        ->name('peminjaman');

    Route::post('/pinjam', [PeminjamanController::class, 'pinjam'])
        ->name('pinjam');

    Route::get('/pengembalian', [PengembalianController::class, 'index'])
        ->name('pengembalian');

    Route::post('/kembalikan/{id}', [PengembalianController::class, 'kembalikan'])
        ->name('kembalikan');
});