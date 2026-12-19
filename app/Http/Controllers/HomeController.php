<?php

namespace App\Http\Controllers;

use App\Models\{Lamaran, Lowongan, Pelamar, Posisi};

class HomeController extends Controller
{
    public function index()
    {
        $terbuka = fn ($q) => $q->where('status', 'buka')->whereDate('tanggal_tutup', '>=', today());

        $lowongans = Lowongan::with('posisi')->withCount('lamarans')
            ->where($terbuka)->orderByDesc('tanggal_buka')->orderByDesc('id')->take(6)->get();

        $stats = [
            'lowongan' => Lowongan::where($terbuka)->count(),
            'posisi' => Posisi::count(),
            'pelamar' => Pelamar::count(),
            'diterima' => Lamaran::where('status', 'diterima')->count(),
        ];
        $posisis = Posisi::orderBy('nama')->pluck('nama');

        // Kartu departemen: jumlah posisi dan lowongan yang masih dibuka
        $departemens = Posisi::withCount(['lowongans as buka_count' => $terbuka])->get()
            ->groupBy('departemen')
            ->map(fn ($g) => ['posisi' => $g->count(), 'buka' => $g->sum('buka_count')])
            ->sortKeys();

        $mingguIni = Lamaran::whereDate('tanggal_lamar', '>=', today()->subDays(7))->count();

        return view('home.index', compact('lowongans', 'stats', 'posisis', 'departemens', 'mingguIni'));
    }
}
