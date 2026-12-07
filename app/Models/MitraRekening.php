<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MitraRekening extends Model
{
    protected $guarded = ['id'];

    public function mitra()
    {
        return $this->belongsTo(Mitra::class, 'mitra_id');
    }

    public function mitraKeuangan()
    {
        return $this->belongsTo(MitraKeuangan::class, 'mitra_keuangan_id');
    }
}
