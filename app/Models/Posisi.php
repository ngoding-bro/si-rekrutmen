<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Posisi extends Model
{
    protected $table = 'posisis';
    protected $guarded = ['id'];

    public function lowongans()
    {
        return $this->hasMany(Lowongan::class);
    }
}
