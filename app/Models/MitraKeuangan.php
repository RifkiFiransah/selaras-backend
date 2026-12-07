<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MitraKeuangan extends Model
{
    protected $guarded = ['id'];

    public function mitra(): BelongsTo
    {
        return $this->belongsTo(Mitra::class, 'mitra_id');
    }
    
    public function mitraRekening(): HasMany
    {
        return $this->hasMany(MitraRekening::class, 'mitra_id', 'mitra_id');
    }
}
