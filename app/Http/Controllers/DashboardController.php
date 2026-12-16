<?php

namespace App\Http\Controllers;

use App\Models\{Dokumen, Lamaran, Lowongan, Pelamar, Seleksi};
use Illuminate\Support\Facades\DB;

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

        return view('dashboard', compact('stats', 'menunggu', 'perStatus', 'terbaru'));
    }
}
