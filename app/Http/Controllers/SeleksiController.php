<?php

namespace App\Http\Controllers;

use App\Models\{Lamaran, Seleksi};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SeleksiController extends Controller
{
    private function rules(): array
    {
        return [
            'lamaran_id' => ['required', 'exists:lamarans,id'],
            'tahap' => ['required', Rule::in(array_keys(Seleksi::TAHAP))],
            'nilai' => ['nullable', 'integer', 'between:0,100'],
            'hasil' => ['required', Rule::in(array_keys(Seleksi::HASIL))],
            'catatan' => ['nullable', 'max:500'],
            'tanggal_seleksi' => ['nullable', 'date'],
        ];
    }

    private function lamarans()
    {
        return Lamaran::with(['pelamar', 'lowongan'])->get()
            ->mapWithKeys(fn ($l) => [$l->id => $l->pelamar->nama . ' - ' . $l->lowongan->judul]);
    }

    public function index()
    {
        $items = Seleksi::whereHas('lamaran')->with('lamaran.pelamar', 'lamaran.lowongan')->latest()->paginate(10);

        return view('seleksi.index', compact('items'));
    }

    public function create()
    {
        return view('seleksi.form', ['item' => new Seleksi, 'lamarans' => $this->lamarans()]);
    }

    public function store(Request $request)
    {
        Seleksi::create($request->validate($this->rules(), $this->pesan()));

        return redirect()->route('seleksi.index')->with('success', 'Data seleksi berhasil ditambahkan.');
    }

    public function edit(Seleksi $seleksi)
    {
        return view('seleksi.form', ['item' => $seleksi, 'lamarans' => $this->lamarans()]);
    }

    public function update(Request $request, Seleksi $seleksi)
    {
        $seleksi->update($request->validate($this->rules(), $this->pesan()));

        return redirect()->route('seleksi.index')->with('success', 'Data seleksi berhasil diperbarui.');
    }

    public function destroy(Seleksi $seleksi)
    {
        $seleksi->delete();

        return redirect()->route('seleksi.index')->with('success', 'Data seleksi berhasil dihapus.');
    }
}
