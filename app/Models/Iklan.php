<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Iklan extends Model
{
    protected $fillable = [
        'mitra_id',
        'judul',
        'deskripsi',
        'gambar',
        'status',
        'tanggal_mulai',
        'tanggal_selesai',
    ];

    public function mitra(): BelongsTo
    {
        return $this->belongsTo(Mitra::class, 'mitra_id');
    }
}
