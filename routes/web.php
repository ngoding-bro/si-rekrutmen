<?php

use App\Http\Controllers\{AuthController, DashboardController, DokumenController, HomeController, KarirController,
    LamaranController, LaporanController, LowonganController, PelamarController, PipelineController,
    PosisiController, SampahController, SeleksiController, StatusController, WawancaraController};
use Illuminate\Support\Facades\Route;

// ---- Halaman publik ----
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/lowongan', [KarirController::class, 'index'])->name('karir.index');
Route::get('/karir/{lowongan}', [KarirController::class, 'show'])->name('karir.show');
Route::post('/karir/{lowongan}', [KarirController::class, 'store'])->name('karir.apply');

Route::view('/cara-melamar', 'home.cara')->name('cara');
Route::get('/cek-status', [StatusController::class, 'form'])->name('status');
Route::post('/cek-status', [StatusController::class, 'cek'])->name('status.cek');

// ---- Autentikasi admin ----
Route::get('/login', [AuthController::class, 'form'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ---- Panel admin (wajib login) ----
Route::prefix('admin')->middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan');
    Route::get('/laporan/export', [LaporanController::class, 'export'])->name('laporan.export');
    Route::get('/pipeline', [PipelineController::class, 'index'])->name('pipeline');
    Route::patch('/lamaran/{lamaran}/status', [PipelineController::class, 'update'])->name('pipeline.status');

    Route::get('/sampah', [SampahController::class, 'index'])->name('sampah.index');
    Route::patch('/sampah/{id}/pulihkan', [SampahController::class, 'restore'])->name('sampah.restore');
    Route::delete('/sampah/{id}', [SampahController::class, 'force'])->name('sampah.force');

    Route::resource('wawancara', WawancaraController::class)->except('show');
    Route::resource('posisi', PosisiController::class)->except('show');
    Route::resource('lowongan', LowonganController::class)->except('show');
    Route::resource('pelamar', PelamarController::class);
    Route::resource('lamaran', LamaranController::class)->except('show');
    Route::resource('dokumen', DokumenController::class)->except('show')->parameters(['dokumen' => 'dokumen']);
    Route::resource('seleksi', SeleksiController::class)->except('show');
});
