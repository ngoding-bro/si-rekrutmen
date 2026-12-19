<?php

namespace App\Http\Resources;

use App\Models\Pelamar;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** Mengatur bentuk JSON pelamar agar rapi dan konsisten. */
class PelamarResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nama' => $this->nama,
            'email' => $this->email,
            'telepon' => $this->telepon,
            'tanggal_lahir' => $this->tanggal_lahir?->toDateString(),
            'pendidikan' => $this->pendidikan,
            'pendidikan_label' => Pelamar::PENDIDIKAN[$this->pendidikan] ?? $this->pendidikan,
            'alamat' => $this->alamat,
            'foto_url' => $this->foto ? asset('storage/' . $this->foto) : null,
            'jumlah_lamaran' => $this->whenCounted('lamarans'),
            'dokumen' => $this->whenLoaded('dokumens', fn () => $this->dokumens->map(fn ($d) => [
                'jenis' => $d->jenis, 'nama_file' => $d->nama_asli, 'url' => $d->url,
            ])),
            'lamaran' => $this->whenLoaded('lamarans', fn () => $this->lamarans->map(fn ($l) => [
                'lowongan' => $l->lowongan->judul ?? null, 'status' => $l->status, 'tanggal_lamar' => $l->tanggal_lamar->toDateString(),
            ])),
            'dibuat_pada' => $this->created_at?->toIso8601String(),
        ];
    }
}
