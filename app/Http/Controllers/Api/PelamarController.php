<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PelamarResource;
use App\Models\Pelamar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PelamarController extends Controller
{
    private function rules(?Pelamar $pelamar = null, bool $parsial = false): array
    {
        $rules = [
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', Rule::unique('pelamars', 'email')->ignore($pelamar)],
            'telepon' => ['required', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'tanggal_lahir' => ['nullable', 'date', 'before:today'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'pendidikan' => ['required', Rule::in(array_keys(Pelamar::PENDIDIKAN))],
        ];
        if ($parsial) {
            foreach ($rules as $k => $v) {
                array_unshift($rules[$k], 'sometimes');
            }
        }

        return $rules;
    }

    // GET /api/pelamar?q=budi&per_page=10
    public function index(Request $request)
    {
        $data = Pelamar::withCount('lamarans')
            ->when($request->q, fn ($q, $s) => $q->where(
                fn ($w) => $w->where('nama', 'like', "%{$s}%")->orWhere('email', 'like', "%{$s}%")
            ))
            ->latest()->paginate($request->integer('per_page', 10));

        return PelamarResource::collection($data);
    }

    // GET /api/pelamar/{id}
    public function show(Pelamar $pelamar)
    {
        return new PelamarResource($pelamar->load('dokumens', 'lamarans.lowongan'));
    }

    // POST /api/pelamar
    public function store(Request $request)
    {
        $pelamar = Pelamar::create($request->validate($this->rules(), $this->pesan()));

        return (new PelamarResource($pelamar))->additional(['message' => 'Pelamar berhasil dibuat.'])
            ->response()->setStatusCode(201);
    }

    // PUT/PATCH /api/pelamar/{id}
    public function update(Request $request, Pelamar $pelamar)
    {
        $pelamar->update($request->validate($this->rules($pelamar, $request->isMethod('PATCH')), $this->pesan()));

        return (new PelamarResource($pelamar))->additional(['message' => 'Pelamar berhasil diperbarui.']);
    }

    // DELETE /api/pelamar/{id}
    public function destroy(Pelamar $pelamar)
    {
        foreach ($pelamar->dokumens as $d) {
            Storage::disk('public')->delete($d->file_path);
        }
        if ($pelamar->foto) {
            Storage::disk('public')->delete($pelamar->foto);
        }
        $pelamar->delete();

        return response()->json(['message' => 'Pelamar berhasil dihapus.']);
    }
}
