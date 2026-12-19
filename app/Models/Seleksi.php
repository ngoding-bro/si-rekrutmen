<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seleksi extends Model
{
    protected $table = 'seleksis';
    protected $guarded = ['id'];

    public const TAHAP = [
        'Administrasi' => 'Administrasi', 'Tes Tulis' => 'Tes Tulis',
        'Wawancara HR' => 'Wawancara HR', 'Wawancara User' => 'Wawancara User',
    ];

    public const HASIL = ['menunggu' => 'Menunggu', 'lulus' => 'Lulus', 'tidak_lulus' => 'Tidak Lulus'];

    protected $casts = ['tanggal_seleksi' => 'date'];

    public function lamaran()
    {
        return $this->belongsTo(Lamaran::class)->withTrashed();
    }
}
