<?php

namespace App\Http\Controllers;

use App\Models\{Lamaran, Lowongan};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Papan kanban: pindahkan lamaran antar tahap dengan drag and drop. */
class PipelineController extends Controller
{
    public function index(Request $request)
    {
        $lowongans = Lowongan::orderBy('judul')->pluck('judul', 'id');
        $kolom = Lamaran::with(['pelamar', 'lowongan'])->withCount('seleksis')
            ->when($request->lowongan, fn ($q, $id) => $q->where('lowongan_id', $id))
            ->latest()->get()->groupBy('status');

        return view('pipeline.index', compact('lowongans', 'kolom'));
    }

    public function update(Request $request, Lamaran $lamaran)
    {
        $data = $request->validate(['status' => ['required', Rule::in(array_keys(Lamaran::STATUS))]]);
        $lamaran->update($data);

        return response()->json([
            'message' => $lamaran->pelamar->nama . ' dipindahkan ke "' . $lamaran->status_label . '".',
            'status' => $lamaran->status,
        ]);
    }
}
