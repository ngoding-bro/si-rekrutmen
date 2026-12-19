<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LowonganResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'judul' => $this->judul,
            'posisi' => $this->whenLoaded('posisi', fn () => [
                'nama' => $this->posisi->nama, 'departemen' => $this->posisi->departemen,
            ]),
            'deskripsi' => $this->deskripsi,
            'lokasi' => $this->lokasi,
            'tipe' => $this->tipe,
            'gaji' => $this->gaji,
            'kuota' => $this->kuota,
            'status' => $this->status,
            'sedang_dibuka' => $this->terbuka,
            'tanggal_buka' => $this->tanggal_buka->toDateString(),
            'tanggal_tutup' => $this->tanggal_tutup->toDateString(),
            'persyaratan' => $this->persyaratan ? array_values(array_filter(array_map('trim', preg_split('/\R/', $this->persyaratan)))) : [],
            'jumlah_pelamar' => $this->whenCounted('lamarans'),
        ];
    }
}
