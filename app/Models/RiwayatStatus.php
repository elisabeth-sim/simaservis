<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatStatus extends Model
{
    protected $table = 'riwayat_status';

    public $timestamps = false;

    protected $fillable = ['tiket_id', 'status', 'catatan', 'user_id', 'waktu'];

    protected $casts = [
        'waktu' => 'datetime',
    ];

    public function tiket(): BelongsTo
    {
        return $this->belongsTo(TiketServis::class, 'tiket_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}