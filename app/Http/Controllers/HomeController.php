<?php

namespace App\Http\Controllers;

use App\Models\{Lamaran, Lowongan, Pelamar, Posisi};
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $lowongans = Lowongan::with('posisi')->withCount('lamarans')
            ->where('status', 'buka')->whereDate('tanggal_tutup', '>=', today())
            ->when($request->q, fn ($q, $s) => $q->where(
                fn ($w) => $w->where('judul', 'like', "%{$s}%")
                    ->orWhereHas('posisi', fn ($p) => $p->where('nama', 'like', "%{$s}%"))
            ))
            ->orderBy('tanggal_tutup')->paginate(6)->withQueryString()->fragment('lowongan');

        $stats = [
            'lowongan' => Lowongan::where('status', 'buka')->count(),
            'posisi' => Posisi::count(),
            'pelamar' => Pelamar::count(),
            'diterima' => Lamaran::where('status', 'diterima')->count(),
        ];

        return view('home.index', compact('lowongans', 'stats'));
    }
}
