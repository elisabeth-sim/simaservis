<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PemakaianPart extends Model
{
    protected $table = 'pemakaian_part';

    protected $fillable = ['tiket_id', 'part_id', 'jumlah', 'harga_satuan'];

    public function tiket(): BelongsTo
    {
        return $this->belongsTo(TiketServis::class, 'tiket_id');
    }

    public function part(): BelongsTo
    {
        return $this->belongsTo(SukuCadang::class, 'part_id');
    }
}