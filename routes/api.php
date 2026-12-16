<?php

use App\Http\Controllers\Api\{LowonganController, PelamarController};
use Illuminate\Support\Facades\Route;

// Semua endpoint berawalan /api  (contoh: GET /api/pelamar)
Route::apiResource('pelamar', PelamarController::class)->names('api.pelamar');
Route::apiResource('lowongan', LowonganController::class)->names('api.lowongan');
