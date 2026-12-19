<?php

namespace App\Http\Controllers;

use App\Models\Lamaran;

/** Tempat sampah: lamaran yang di-soft-delete bisa dipulihkan atau dihapus permanen. */
class SampahController extends Controller
{
    public function index()
    {
        $items = Lamaran::onlyTrashed()->with(['pelamar', 'lowongan'])->latest('deleted_at')->paginate(10);

        return view('sampah.index', compact('items'));
    }

    public function restore($id)
    {
        Lamaran::onlyTrashed()->findOrFail($id)->restore();

        return back()->with('success', 'Lamaran berhasil dipulihkan.');
    }

    public function force($id)
    {
        Lamaran::onlyTrashed()->findOrFail($id)->forceDelete();

        return back()->with('success', 'Lamaran dihapus permanen.');
    }
}
