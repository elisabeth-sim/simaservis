<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class TiketServis extends Model
{
    protected $table = 'tiket_servis';

    // Urutan status yang wajib diikuti (F06)
    public const STATUS = [
        'Diterima',
        'Diagnosa',
        'Menunggu persetujuan biaya',
        'Dalam perbaikan',
        'Selesai - siap diambil',
        'Diambil',
    ];

    protected $fillable = [
        'no_tiket', 'pelanggan_id', 'teknisi_id', 'jenis_perangkat', 'merek',
        'no_seri', 'keluhan', 'kelengkapan', 'foto', 'status', 'biaya_jasa',
        'tgl_masuk', 'tgl_selesai',
    ];

    protected $casts = [
        'tgl_masuk' => 'datetime',
        'tgl_selesai' => 'datetime',
    ];

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class, 'pelanggan_id');
    }

    public function teknisi(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teknisi_id');
    }

    public function riwayat(): HasMany
    {
        return $this->hasMany(RiwayatStatus::class, 'tiket_id');
    }

    public function pemakaian(): HasMany
    {
        return $this->hasMany(PemakaianPart::class, 'tiket_id');
    }

    public function pembayaran(): HasOne
    {
        return $this->hasOne(Pembayaran::class, 'tiket_id');
    }
}