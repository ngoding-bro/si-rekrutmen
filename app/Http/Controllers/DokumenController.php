<?php

namespace App\Http\Controllers;

use App\Models\{Dokumen, Pelamar};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class DokumenController extends Controller
{
    private function rules(bool $wajibFile): array
    {
        return [
            'pelamar_id' => ['required', 'exists:pelamars,id'],
            'jenis' => ['required', Rule::in(array_keys(Dokumen::JENIS))],
            'file' => [$wajibFile ? 'required' : 'nullable', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:4096'],
        ];
    }

    public function index()
    {
        $items = Dokumen::with('pelamar')->latest()->paginate(10);

        return view('dokumen.index', compact('items'));
    }

    public function create()
    {
        return view('dokumen.form', ['item' => new Dokumen, 'pelamars' => Pelamar::orderBy('nama')->pluck('nama', 'id')]);
    }

    // UPLOAD file
    public function store(Request $request)
    {
        $data = $request->validate($this->rules(true), $this->pesan());
        $file = $request->file('file');
        Dokumen::create([
            'pelamar_id' => $data['pelamar_id'],
            'jenis' => $data['jenis'],
            'file_path' => $file->store('dokumen', 'public'),
            'nama_asli' => $file->getClientOriginalName(),
        ]);

        return redirect()->route('dokumen.index')->with('success', 'Dokumen berhasil diunggah.');
    }

    public function edit(Dokumen $dokumen)
    {
        return view('dokumen.form', ['item' => $dokumen, 'pelamars' => Pelamar::orderBy('nama')->pluck('nama', 'id')]);
    }

    // GANTI file
    public function update(Request $request, Dokumen $dokumen)
    {
        $data = $request->validate($this->rules(false), $this->pesan());
        $dokumen->fill(['pelamar_id' => $data['pelamar_id'], 'jenis' => $data['jenis']]);

        if ($request->hasFile('file')) {
            Storage::disk('public')->delete($dokumen->file_path);
            $file = $request->file('file');
            $dokumen->file_path = $file->store('dokumen', 'public');
            $dokumen->nama_asli = $file->getClientOriginalName();
        }
        $dokumen->save();

        return redirect()->route('dokumen.index')->with('success', 'Dokumen berhasil diperbarui.');
    }

    // HAPUS file
    public function destroy(Dokumen $dokumen)
    {
        Storage::disk('public')->delete($dokumen->file_path);
        $dokumen->delete();

        return redirect()->route('dokumen.index')->with('success', 'Dokumen berhasil dihapus.');
    }
}
