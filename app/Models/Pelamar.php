<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelamar extends Model
{
    use HasFactory;

    protected $table = 'pelamars';
    protected $guarded = ['id'];

    public const PENDIDIKAN = ['SMA' => 'SMA/SMK', 'D3' => 'D3', 'S1' => 'S1', 'S2' => 'S2'];

    protected $casts = ['tanggal_lahir' => 'date'];

    public function dokumens()
    {
        return $this->hasMany(Dokumen::class);
    }

    public function lamarans()
    {
        return $this->hasMany(Lamaran::class);
    }
}
