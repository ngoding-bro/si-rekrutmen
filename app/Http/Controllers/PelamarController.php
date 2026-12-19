<?php

namespace App\Http\Controllers;

use App\Models\Pelamar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PelamarController extends Controller
{
    private function rules(?Pelamar $pelamar = null): array
    {
        return [
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', Rule::unique('pelamars', 'email')->ignore($pelamar)],
            'telepon' => ['required', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'tanggal_lahir' => ['nullable', 'date', 'before:today'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'pendidikan' => ['required', Rule::in(array_keys(Pelamar::PENDIDIKAN))],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ];
    }

    // Fitur SEARCH + PAGINATION
    public function index(Request $request)
    {
        $items = Pelamar::withCount('lamarans')
            ->when($request->q, fn ($q, $s) => $q->where(
                fn ($w) => $w->where('nama', 'like', "%{$s}%")->orWhere('email', 'like', "%{$s}%")
            ))
            ->when($request->pendidikan, fn ($q, $p) => $q->where('pendidikan', $p))
            ->latest()->paginate(5)->withQueryString();

        return view('pelamar.index', compact('items'));
    }

    public function create()
    {
        return view('pelamar.form', ['item' => new Pelamar]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->pesan());

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('foto', 'public');
        }
        Pelamar::create($data);

        return redirect()->route('pelamar.index')->with('success', 'Pelamar berhasil ditambahkan.');
    }

    public function show(Pelamar $pelamar)
    {
        $pelamar->load(['dokumens', 'lamarans.lowongan', 'lamarans.seleksis']);

        return view('pelamar.show', ['item' => $pelamar]);
    }

    public function edit(Pelamar $pelamar)
    {
        return view('pelamar.form', ['item' => $pelamar]);
    }

    public function update(Request $request, Pelamar $pelamar)
    {
        $data = $request->validate($this->rules($pelamar), $this->pesan());

        if ($request->hasFile('foto')) {            // ganti foto
            if ($pelamar->foto) {
                Storage::disk('public')->delete($pelamar->foto);
            }
            $data['foto'] = $request->file('foto')->store('foto', 'public');
        } elseif ($request->boolean('hapus_foto')) { // hapus foto
            if ($pelamar->foto) {
                Storage::disk('public')->delete($pelamar->foto);
            }
            $data['foto'] = null;
        } else {
            unset($data['foto']);
        }
        $pelamar->update($data);

        return redirect()->route('pelamar.index')->with('success', 'Pelamar berhasil diperbarui.');
    }

    public function destroy(Pelamar $pelamar)
    {
        foreach ($pelamar->dokumens as $d) {
            Storage::disk('public')->delete($d->file_path);
        }
        if ($pelamar->foto) {
            Storage::disk('public')->delete($pelamar->foto);
        }
        $pelamar->delete();

        return redirect()->route('pelamar.index')->with('success', 'Pelamar berhasil dihapus.');
    }
}
