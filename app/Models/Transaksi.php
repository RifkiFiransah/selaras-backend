<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaksi extends Model
{
    protected $guarded = ['id'];

    public function order(): BelongsTo {
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function pembayaran(): BelongsTo {
        return $this->belongsTo(Pembayaran::class, 'pembayaran_id');
    }
}
