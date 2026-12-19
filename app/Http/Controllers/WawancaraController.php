<?php

namespace App\Http\Controllers;

use App\Models\{Lamaran, Wawancara};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class WawancaraController extends Controller
{
    private function rules(): array
    {
        return [
            'lamaran_id' => ['required', Rule::exists('lamarans', 'id')->whereNull('deleted_at')],
            'tanggal' => ['required', 'date'],
            'jam' => ['required', 'date_format:H:i'],
            'tempat' => ['required', 'max:150'],
            'pewawancara' => ['required', 'max:100'],
            'catatan' => ['nullable', 'max:500'],
        ];
    }

    private function lamarans()
    {
        return Lamaran::with(['pelamar', 'lowongan'])->get()
            ->mapWithKeys(fn ($l) => [$l->id => $l->pelamar->nama . ' - ' . $l->lowongan->judul]);
    }

    public function index(Request $request)
    {
        $tampil = $request->input('tampil', 'mendatang');
        $items = Wawancara::whereHas('lamaran')->with('lamaran.pelamar', 'lamaran.lowongan')
            ->when($tampil === 'mendatang', fn ($q) => $q->whereDate('tanggal', '>=', today())->orderBy('tanggal')->orderBy('jam'))
            ->when($tampil === 'selesai', fn ($q) => $q->whereDate('tanggal', '<', today())->orderByDesc('tanggal')->orderByDesc('jam'))
            ->when($tampil === 'semua', fn ($q) => $q->orderByDesc('tanggal')->orderBy('jam'))
            ->paginate(10)->withQueryString();

        return view('wawancara.index', compact('items', 'tampil'));
    }

    public function create()
    {
        return view('wawancara.form', ['item' => new Wawancara, 'lamarans' => $this->lamarans()]);
    }

    public function store(Request $request)
    {
        Wawancara::create($request->validate($this->rules(), $this->pesan()));

        return redirect()->route('wawancara.index')->with('success', 'Jadwal wawancara berhasil ditambahkan.');
    }

    public function edit(Wawancara $wawancara)
    {
        return view('wawancara.form', ['item' => $wawancara, 'lamarans' => $this->lamarans()]);
    }

    public function update(Request $request, Wawancara $wawancara)
    {
        $wawancara->update($request->validate($this->rules(), $this->pesan()));

        return redirect()->route('wawancara.index')->with('success', 'Jadwal wawancara berhasil diperbarui.');
    }

    public function destroy(Wawancara $wawancara)
    {
        $wawancara->delete();

        return redirect()->route('wawancara.index')->with('success', 'Jadwal wawancara berhasil dihapus.');
    }
}
