<?php

namespace App\Http\Controllers;

use App\Models\{Lowongan, Posisi};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LowonganController extends Controller
{
    private function rules(): array
    {
        return [
            'posisi_id' => ['required', 'exists:posisis,id'],
            'judul' => ['required', 'max:150'],
            'deskripsi' => ['nullable', 'max:1000'],
            'lokasi' => ['required', 'max:100'],
            'tipe' => ['required', Rule::in(array_keys(Lowongan::TIPE))],
            'gaji' => ['nullable', 'max:50'],
            'persyaratan' => ['nullable', 'max:2000'],
            'kuota' => ['required', 'integer', 'min:1'],
            'status' => ['required', Rule::in(['buka', 'tutup'])],
            'tanggal_buka' => ['required', 'date'],
            'tanggal_tutup' => ['required', 'date', 'after_or_equal:tanggal_buka'],
        ];
    }

    public function index(Request $request)
    {
        $items = Lowongan::with('posisi')->withCount('lamarans')
            ->when($request->q, fn ($q, $s) => $q->where('judul', 'like', "%{$s}%"))
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest()->paginate(5)->withQueryString();

        return view('lowongan.index', compact('items'));
    }

    public function create()
    {
        return view('lowongan.form', ['item' => new Lowongan, 'posisis' => Posisi::orderBy('nama')->pluck('nama', 'id')]);
    }

    public function store(Request $request)
    {
        Lowongan::create($request->validate($this->rules(), $this->pesan()));

        return redirect()->route('lowongan.index')->with('success', 'Lowongan berhasil ditambahkan.');
    }

    public function edit(Lowongan $lowongan)
    {
        return view('lowongan.form', ['item' => $lowongan, 'posisis' => Posisi::orderBy('nama')->pluck('nama', 'id')]);
    }

    public function update(Request $request, Lowongan $lowongan)
    {
        $lowongan->update($request->validate($this->rules(), $this->pesan()));

        return redirect()->route('lowongan.index')->with('success', 'Lowongan berhasil diperbarui.');
    }

    public function destroy(Lowongan $lowongan)
    {
        $lowongan->delete();

        return redirect()->route('lowongan.index')->with('success', 'Lowongan berhasil dihapus.');
    }
}
