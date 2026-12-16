<?php

use App\Http\Controllers\{DashboardController, DokumenController, HomeController, KarirController, LamaranController,
    LaporanController, LowonganController, PelamarController, PosisiController, SeleksiController};
use Illuminate\Support\Facades\Route;

// ---- Halaman publik ----
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/karir/{lowongan}', [KarirController::class, 'show'])->name('karir.show');
Route::post('/karir/{lowongan}', [KarirController::class, 'store'])->name('karir.apply');

// ---- Panel admin ----
Route::prefix('admin')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan');

    Route::resource('posisi', PosisiController::class)->except('show');
    Route::resource('lowongan', LowonganController::class)->except('show');
    Route::resource('pelamar', PelamarController::class);
    Route::resource('lamaran', LamaranController::class)->except('show');
    Route::resource('dokumen', DokumenController::class)->except('show')->parameters(['dokumen' => 'dokumen']);
    Route::resource('seleksi', SeleksiController::class)->except('show');
});
