<?php

namespace App\Http\Controllers;

use App\Models\{Dokumen, Lamaran, Lowongan, Pelamar, Wawancara};
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            ['Lowongan dibuka', Lowongan::where('status', 'buka')->count(), 'megaphone', 'sun'],
            ['Pelamar', Pelamar::count(), 'people', 'ink'],
            ['Lamaran masuk', Lamaran::count(), 'file-earmark-person', 'mint'],
            ['Dokumen', Dokumen::count(), 'folder2-open', 'coral'],
        ];
        $menunggu = Lamaran::where('status', 'diproses')->count();
        $perStatus = Lamaran::select('status', DB::raw('COUNT(*) as n'))->groupBy('status')->pluck('n', 'status');
        $terbaru = Lamaran::with(['pelamar', 'lowongan'])->latest()->take(6)->get();

        $perLowongan = Lowongan::withCount('lamarans')->orderByDesc('lamarans_count')->take(6)->get();
        $lowLabel = $perLowongan->map(fn ($l) => Str::limit($l->judul, 18))->all();
        $lowData = $perLowongan->pluck('lamarans_count')->all();

        $edu = Pelamar::select('pendidikan', DB::raw('COUNT(*) as n'))->groupBy('pendidikan')->pluck('n', 'pendidikan');
        $eduLabel = $edu->keys()->map(fn ($k) => Pelamar::PENDIDIKAN[$k] ?? $k)->all();
        $eduData = $edu->values()->all();

        $jadwal = Wawancara::whereHas('lamaran')->with('lamaran.pelamar', 'lamaran.lowongan')
            ->whereDate('tanggal', '>=', today())->orderBy('tanggal')->orderBy('jam')->take(4)->get();

        return view('dashboard', compact('jadwal', 'stats', 'menunggu', 'perStatus', 'terbaru', 'lowLabel', 'lowData', 'eduLabel', 'eduData'));
    }
}
