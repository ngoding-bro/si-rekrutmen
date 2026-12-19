<?php

namespace App\Http\Controllers;

use App\Models\{Lamaran, Lowongan, Pelamar};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LamaranController extends Controller
{
    private function rules(Request $request, ?Lamaran $lamaran = null): array
    {
        return [
            'pelamar_id' => ['required', 'exists:pelamars,id'],
            'lowongan_id' => [
                'required', 'exists:lowongans,id',
                Rule::unique('lamarans')->where('pelamar_id', $request->pelamar_id)->ignore($lamaran),
            ],
            'status' => ['required', Rule::in(array_keys(Lamaran::STATUS))],
            'tanggal_lamar' => ['required', 'date'],
        ];
    }

    private function pesanLamaran(): array
    {
        return ['lowongan_id.unique' => 'Pelamar ini sudah melamar pada lowongan tersebut.'] + $this->pesan();
    }

    private function opsi(): array
    {
        return [
            'pelamars' => Pelamar::orderBy('nama')->pluck('nama', 'id'),
            'lowongans' => Lowongan::orderBy('judul')->pluck('judul', 'id'),
        ];
    }

    public function index(Request $request)
    {
        $items = Lamaran::with(['pelamar', 'lowongan'])->withCount('seleksis')
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest()->paginate(10)->withQueryString();

        return view('lamaran.index', compact('items'));
    }

    public function create()
    {
        return view('lamaran.form', ['item' => new Lamaran] + $this->opsi());
    }

    public function store(Request $request)
    {
        Lamaran::create($request->validate($this->rules($request), $this->pesanLamaran()));

        return redirect()->route('lamaran.index')->with('success', 'Lamaran berhasil ditambahkan.');
    }

    public function edit(Lamaran $lamaran)
    {
        return view('lamaran.form', ['item' => $lamaran] + $this->opsi());
    }

    public function update(Request $request, Lamaran $lamaran)
    {
        $lamaran->update($request->validate($this->rules($request, $lamaran), $this->pesanLamaran()));

        return redirect()->route('lamaran.index')->with('success', 'Lamaran berhasil diperbarui.');
    }

    public function destroy(Lamaran $lamaran)
    {
        $lamaran->delete();

        return redirect()->route('lamaran.index')->with('success', 'Lamaran dipindahkan ke tempat sampah. Masih bisa dipulihkan.');
    }
}
