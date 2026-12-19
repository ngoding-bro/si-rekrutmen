<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wawancara extends Model
{
    protected $table = 'wawancaras';
    protected $guarded = ['id'];
    protected $casts = ['tanggal' => 'date'];

    public function lamaran()
    {
        return $this->belongsTo(Lamaran::class)->withTrashed();
    }

    // Jam disimpan HH:MM:SS, ditampilkan HH:MM
    public function getJamSingkatAttribute(): string
    {
        return substr($this->jam, 0, 5);
    }
}
