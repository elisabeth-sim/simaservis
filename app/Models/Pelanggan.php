<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pelanggan extends Model
{
    protected $table = 'pelanggan';

    protected $fillable = ['nama', 'no_hp', 'email', 'alamat'];

    public function tiket(): HasMany
    {
        return $this->hasMany(TiketServis::class, 'pelanggan_id');
    }
}