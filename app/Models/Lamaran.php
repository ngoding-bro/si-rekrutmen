<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lamaran extends Model
{
    use SoftDeletes;   // hapus = isi deleted_at, data masih bisa dipulihkan

    protected $table = 'lamarans';
    protected $guarded = ['id'];

    public const STATUS = [
        'diproses' => 'Diproses',
        'lulus_administrasi' => 'Lulus Administrasi',
        'wawancara' => 'Wawancara',
        'diterima' => 'Diterima',
        'ditolak' => 'Ditolak',
    ];

    protected $casts = ['tanggal_lamar' => 'date'];

    public function pelamar()
    {
        return $this->belongsTo(Pelamar::class);
    }

    public function lowongan()
    {
        return $this->belongsTo(Lowongan::class);
    }

    public function wawancaras()
    {
        return $this->hasMany(Wawancara::class)->orderBy('tanggal')->orderBy('jam');
    }

    public function seleksis()
    {
        return $this->hasMany(Seleksi::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS[$this->status] ?? $this->status;
    }

    public function getBadgeAttribute(): string
    {
        return [
            'diterima' => 'success', 'ditolak' => 'danger',
            'wawancara' => 'info', 'lulus_administrasi' => 'primary',
        ][$this->status] ?? 'secondary';
    }
}
