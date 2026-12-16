<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lowongan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LowonganController extends Controller
{
    private function rules(bool $parsial = false): array
    {
        $rules = [
            'posisi_id' => ['required', 'exists:posisis,id'],
            'judul' => ['required', 'max:150'],
            'deskripsi' => ['nullable', 'max:1000'],
            'kuota' => ['required', 'integer', 'min:1'],
            'status' => ['required', Rule::in(['buka', 'tutup'])],
            'tanggal_buka' => ['required', 'date'],
            'tanggal_tutup' => ['required', 'date', 'after_or_equal:tanggal_buka'],
        ];
        if ($parsial) {
            foreach ($rules as $k => $v) {
                array_unshift($rules[$k], 'sometimes');
            }
        }

        return $rules;
    }

    // GET /api/lowongan?status=buka&q=developer
    public function index(Request $request)
    {
        return Lowongan::with('posisi')->withCount('lamarans')
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->q, fn ($q, $s) => $q->where('judul', 'like', "%{$s}%"))
            ->latest()->paginate($request->integer('per_page', 10));
    }

    public function show(Lowongan $lowongan)
    {
        return $lowongan->load('posisi')->loadCount('lamarans');
    }

    public function store(Request $request)
    {
        $lowongan = Lowongan::create($request->validate($this->rules(), $this->pesan()));

        return response()->json(['message' => 'Lowongan berhasil dibuat.', 'data' => $lowongan->load('posisi')], 201);
    }

    public function update(Request $request, Lowongan $lowongan)
    {
        $lowongan->update($request->validate($this->rules($request->isMethod('PATCH')), $this->pesan()));

        return response()->json(['message' => 'Lowongan berhasil diperbarui.', 'data' => $lowongan->load('posisi')]);
    }

    public function destroy(Lowongan $lowongan)
    {
        $lowongan->delete();

        return response()->json(['message' => 'Lowongan berhasil dihapus.']);
    }
}
