<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index()
    {
        // 1. INNER JOIN: hanya lamaran yang punya pelamar, lowongan, dan posisi
        $inner = DB::table('lamarans')
            ->join('pelamars', 'pelamars.id', '=', 'lamarans.pelamar_id')
            ->join('lowongans', 'lowongans.id', '=', 'lamarans.lowongan_id')
            ->join('posisis', 'posisis.id', '=', 'lowongans.posisi_id')
            ->select('pelamars.nama as pelamar', 'lowongans.judul', 'posisis.nama as posisi',
                'lamarans.status', 'lamarans.tanggal_lamar')
            ->orderBy('lamarans.tanggal_lamar', 'desc')
            ->get();

        // 2. LEFT JOIN: semua lowongan beserta jumlah pelamar (termasuk yang 0)
        $left = DB::table('lowongans')
            ->leftJoin('lamarans', 'lamarans.lowongan_id', '=', 'lowongans.id')
            ->select('lowongans.judul', 'lowongans.kuota', 'lowongans.status',
                DB::raw('COUNT(lamarans.id) as total_pelamar'))
            ->groupBy('lowongans.id', 'lowongans.judul', 'lowongans.kuota', 'lowongans.status')
            ->get();

        // 3. RIGHT JOIN: semua lamaran beserta jumlah tahap seleksi (termasuk yang belum diseleksi)
        $right = DB::table('seleksis')
            ->rightJoin('lamarans', 'seleksis.lamaran_id', '=', 'lamarans.id')
            ->join('pelamars', 'pelamars.id', '=', 'lamarans.pelamar_id')
            ->select('pelamars.nama', 'lamarans.status',
                DB::raw('COUNT(seleksis.id) as jumlah_tahap'), DB::raw('AVG(seleksis.nilai) as rata_nilai'))
            ->groupBy('lamarans.id', 'pelamars.nama', 'lamarans.status')
            ->get();

        return view('laporan.index', compact('inner', 'left', 'right'));
    }
}
