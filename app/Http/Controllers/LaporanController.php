<?php

namespace App\Http\Controllers;

use App\Models\Lamaran;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    // INNER JOIN: hanya lamaran yang punya pelamar, lowongan, dan posisi
    private function lamaranLengkap()
    {
        return DB::table('lamarans')
            ->join('pelamars', 'pelamars.id', '=', 'lamarans.pelamar_id')
            ->join('lowongans', 'lowongans.id', '=', 'lamarans.lowongan_id')
            ->join('posisis', 'posisis.id', '=', 'lowongans.posisi_id')
            ->whereNull('lamarans.deleted_at')
            ->select('pelamars.nama as pelamar', 'lowongans.judul', 'posisis.nama as posisi',
                'lamarans.status', 'lamarans.tanggal_lamar')
            ->orderBy('lamarans.tanggal_lamar', 'desc')
            ->get();
    }

    public function index()
    {
        $inner = $this->lamaranLengkap();

        // LEFT JOIN: semua lowongan beserta jumlah pelamar (termasuk yang 0)
        $left = DB::table('lowongans')
            ->leftJoin('lamarans', fn ($j) => $j->on('lamarans.lowongan_id', '=', 'lowongans.id')->whereNull('lamarans.deleted_at'))
            ->select('lowongans.judul', 'lowongans.kuota', 'lowongans.status',
                DB::raw('COUNT(lamarans.id) as total_pelamar'))
            ->groupBy('lowongans.id', 'lowongans.judul', 'lowongans.kuota', 'lowongans.status')
            ->get();

        // RIGHT JOIN: semua lamaran beserta jumlah tahap seleksi (termasuk yang belum diseleksi)
        $right = DB::table('seleksis')
            ->rightJoin('lamarans', 'seleksis.lamaran_id', '=', 'lamarans.id')
            ->join('pelamars', 'pelamars.id', '=', 'lamarans.pelamar_id')
            ->whereNull('lamarans.deleted_at')
            ->select('pelamars.nama', 'lamarans.status',
                DB::raw('COUNT(seleksis.id) as jumlah_tahap'), DB::raw('AVG(seleksis.nilai) as rata_nilai'))
            ->groupBy('lamarans.id', 'pelamars.nama', 'lamarans.status')
            ->get();

        return view('laporan.index', compact('inner', 'left', 'right'));
    }

    // Unduh hasil INNER JOIN sebagai CSV (bisa dibuka di Excel)
    public function export()
    {
        $rows = $this->lamaranLengkap();

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Pelamar', 'Lowongan', 'Posisi', 'Tanggal Lamar', 'Status']);
            foreach ($rows as $r) {
                fputcsv($out, [$r->pelamar, $r->judul, $r->posisi, $r->tanggal_lamar, Lamaran::STATUS[$r->status] ?? $r->status]);
            }
            fclose($out);
        }, 'laporan-lamaran.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
