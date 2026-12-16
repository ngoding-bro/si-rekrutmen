<?php

namespace App\Http\Controllers;

use App\Models\Posisi;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PosisiController extends Controller
{
    private function rules(?Posisi $posisi = null): array
    {
        return [
            'nama' => ['required', 'max:100', Rule::unique('posisis', 'nama')->ignore($posisi)],
            'departemen' => ['required', 'max:100'],
            'deskripsi' => ['nullable', 'max:500'],
        ];
    }

    public function index()
    {
        $items = Posisi::withCount('lowongans')->orderBy('nama')->paginate(10);

        return view('posisi.index', compact('items'));
    }

    public function create()
    {
        return view('posisi.form', ['item' => new Posisi]);
    }

    public function store(Request $request)
    {
        Posisi::create($request->validate($this->rules(), $this->pesan()));

        return redirect()->route('posisi.index')->with('success', 'Posisi berhasil ditambahkan.');
    }

    public function edit(Posisi $posisi)
    {
        return view('posisi.form', ['item' => $posisi]);
    }

    public function update(Request $request, Posisi $posisi)
    {
        $posisi->update($request->validate($this->rules($posisi), $this->pesan()));

        return redirect()->route('posisi.index')->with('success', 'Posisi berhasil diperbarui.');
    }

    public function destroy(Posisi $posisi)
    {
        $posisi->delete();

        return redirect()->route('posisi.index')->with('success', 'Posisi berhasil dihapus.');
    }
}
