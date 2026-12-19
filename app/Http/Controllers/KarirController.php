<?php

namespace App\Http\Controllers;

use App\Models\{Dokumen, Lamaran, Lowongan, Pelamar, Posisi};
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/** Halaman publik: detail lowongan dan form lamar. */
class KarirController extends Controller
{
    // Halaman daftar lowongan lengkap: pencarian, filter, urutan, pagination
    public function index(Request $request)
    {
        $lowongans = Lowongan::with('posisi')->withCount('lamarans')
            ->when(! $request->boolean('semua'), fn ($q) => $q->where('status', 'buka')->whereDate('tanggal_tutup', '>=', today()))
            ->when($request->q, fn ($q, $s) => $q->where(
                fn ($w) => $w->where('judul', 'like', "%{$s}%")
                    ->orWhereHas('posisi', fn ($p) => $p->where('nama', 'like', "%{$s}%"))
            ))
            ->when($request->dept, fn ($q, $d) => $q->whereHas('posisi', fn ($p) => $p->where('departemen', $d)))
            ->when($request->tipe, fn ($q, $t) => $q->where('tipe', $t))
            ->when($request->sort === 'segera', fn ($q) => $q->orderBy('tanggal_tutup'))
            ->when($request->sort === 'kuota', fn ($q) => $q->orderByDesc('kuota'))
            ->when($request->sort === 'populer', fn ($q) => $q->orderByDesc('lamarans_count'))
            ->orderByDesc('tanggal_buka')->orderByDesc('id')
            ->paginate(9)->withQueryString();

        $departemens = Posisi::distinct()->orderBy('departemen')->pluck('departemen');

        return view('home.lowongan', compact('lowongans', 'departemens'));
    }

    public function show(Lowongan $lowongan)
    {
        $lowongan->load('posisi')->loadCount('lamarans');

        $related = Lowongan::with('posisi')->withCount('lamarans')
            ->where('id', '!=', $lowongan->id)
            ->where('status', 'buka')->whereDate('tanggal_tutup', '>=', today())
            ->whereHas('posisi', fn ($p) => $p->where('departemen', $lowongan->posisi->departemen))
            ->take(3)->get();

        return view('home.karir', ['l' => $lowongan, 'related' => $related]);
    }

    public function store(Request $request, Lowongan $lowongan)
    {
        if (! $lowongan->terbuka) {
            return back()->with('error', 'Maaf, lowongan ini sudah ditutup.');
        }

        $data = $request->validate([
            'nama' => ['required', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'telepon' => ['required', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'pendidikan' => ['required', Rule::in(array_keys(Pelamar::PENDIDIKAN))],
            'cv' => ['required', 'mimes:pdf,doc,docx', 'max:4096'],
        ], ['cv.required' => 'CV wajib diunggah.', 'cv.mimes' => 'CV harus berformat PDF, DOC, atau DOCX.'] + $this->pesan());

        $pelamar = Pelamar::firstOrCreate(['email' => $data['email']], Arr::only($data, ['nama', 'telepon', 'pendidikan']));

        if (Lamaran::withTrashed()->where('pelamar_id', $pelamar->id)->where('lowongan_id', $lowongan->id)->exists()) {
            return back()->withInput()->withErrors(['email' => 'Email ini sudah pernah melamar pada lowongan tersebut.']);
        }

        $file = $request->file('cv');
        DB::transaction(function () use ($pelamar, $lowongan, $file) {
            Dokumen::create([
                'pelamar_id' => $pelamar->id, 'jenis' => 'CV',
                'file_path' => $file->store('dokumen', 'public'),
                'nama_asli' => $file->getClientOriginalName(),
            ]);
            Lamaran::create([
                'pelamar_id' => $pelamar->id, 'lowongan_id' => $lowongan->id,
                'status' => 'diproses', 'tanggal_lamar' => today(),
            ]);
        });

        return redirect()->route('karir.show', $lowongan)->with('applied', $pelamar->nama);
    }
}
