<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\LowonganResource;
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
            'lokasi' => ['sometimes', 'required', 'max:100'],
            'tipe' => ['sometimes', 'required', Rule::in(array_keys(Lowongan::TIPE))],
            'gaji' => ['nullable', 'max:50'],
            'persyaratan' => ['nullable', 'max:2000'],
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
        $data = Lowongan::with('posisi')->withCount('lamarans')
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->q, fn ($q, $s) => $q->where('judul', 'like', "%{$s}%"))
            ->latest()->paginate($request->integer('per_page', 10));

        return LowonganResource::collection($data);
    }

    public function show(Lowongan $lowongan)
    {
        return new LowonganResource($lowongan->load('posisi')->loadCount('lamarans'));
    }

    public function store(Request $request)
    {
        $lowongan = Lowongan::create($request->validate($this->rules(), $this->pesan()));

        return (new LowonganResource($lowongan->load('posisi')))->additional(['message' => 'Lowongan berhasil dibuat.'])
            ->response()->setStatusCode(201);
    }

    public function update(Request $request, Lowongan $lowongan)
    {
        $lowongan->update($request->validate($this->rules($request->isMethod('PATCH')), $this->pesan()));

        return (new LowonganResource($lowongan->load('posisi')))->additional(['message' => 'Lowongan berhasil diperbarui.']);
    }

    public function destroy(Lowongan $lowongan)
    {
        $lowongan->delete();

        return response()->json(['message' => 'Lowongan berhasil dihapus.']);
    }
}
