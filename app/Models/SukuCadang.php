<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SukuCadang extends Model
{
    protected $table = 'suku_cadang';

    protected $fillable = ['kode', 'nama', 'kategori', 'stok', 'stok_minimum', 'harga'];

    public function pemakaian(): HasMany
    {
        return $this->hasMany(PemakaianPart::class, 'part_id');
    }

    // Untuk peringatan stok minimum (F08)
    public function scopeStokMenipis(Builder $query): Builder
    {
        return $query->whereColumn('stok', '<=', 'stok_minimum');
    }
}