<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lowongan extends Model
{
    protected $table = 'lowongans';
    protected $guarded = ['id'];

    public const TIPE = ['Penuh Waktu' => 'Penuh Waktu', 'Kontrak' => 'Kontrak', 'Magang' => 'Magang', 'Paruh Waktu' => 'Paruh Waktu'];

    protected $casts = ['tanggal_buka' => 'date', 'tanggal_tutup' => 'date'];

    public function posisi()
    {
        return $this->belongsTo(Posisi::class);
    }

    public function getTerbukaAttribute(): bool
    {
        return $this->status === 'buka' && $this->tanggal_tutup->copy()->endOfDay()->isFuture();
    }

    public function lamarans()
    {
        return $this->hasMany(Lamaran::class);
    }
}
