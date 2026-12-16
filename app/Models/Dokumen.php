<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dokumen extends Model
{
    protected $table = 'dokumens';
    protected $guarded = ['id'];

    public const JENIS = [
        'CV' => 'CV', 'Ijazah' => 'Ijazah', 'Transkrip' => 'Transkrip Nilai',
        'KTP' => 'KTP', 'Sertifikat' => 'Sertifikat',
    ];

    public function pelamar()
    {
        return $this->belongsTo(Pelamar::class);
    }

    public function getUrlAttribute(): string
    {
        return asset('storage/' . $this->file_path);
    }
}
