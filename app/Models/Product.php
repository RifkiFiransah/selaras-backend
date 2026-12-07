<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $guarded = ['id'];

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function setNameAttribute($val) {
        $this->attributes['name'] = $val;
        $this->attributes['slug'] = Str::slug($val);
    }

    public function catalog(): BelongsTo {
        return $this->belongsTo(Catalog::class, 'catalog_id');
    }

    public function mitra(): BelongsTo {
        return $this->belongsTo(Mitra::class, 'mitra_id');
    }

    public function sizes(): HasMany {
        return $this->hasMany(ProductSize::class);
    }

    public function colors(): HasMany {
        return $this->hasMany(ProductColor::class);
    }

    public function Carts(): HasMany {
        return $this->hasMany(Cart::class);
    }
}
