<?php

namespace App\Http\Controllers;

use App\Models\Pelamar;
use Illuminate\Http\Request;

/** Pelamar mengecek status lamaran dengan email dan nomor telepon. */
class StatusController extends Controller
{
    public function form()
    {
        return view('home.status', ['pelamar' => null]);
    }

    public function cek(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'telepon' => ['required', 'max:20'],
        ], $this->pesan());

        $digits = fn ($s) => preg_replace('/\D/', '', $s);
        $pelamar = Pelamar::with(['lamarans.lowongan', 'lamarans.seleksis', 'lamarans.wawancaras'])->where('email', $data['email'])->first();

        if (! $pelamar || $digits($pelamar->telepon) !== $digits($data['telepon'])) {
            return back()->withInput()->with('error', 'Data tidak ditemukan. Periksa email dan nomor telepon yang kamu pakai saat melamar.');
        }

        return view('home.status', compact('pelamar'));
    }
}
