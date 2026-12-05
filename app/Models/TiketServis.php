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

    public const JENIS_PERANGKAT = ['Laptop', 'PC', 'Printer', 'Router', 'Lainnya'];

    protected $fillable = [
        'no_tiket', 'pelanggan_id', 'teknisi_id', 'jenis_perangkat', 'merek',
        'no_seri', 'keluhan', 'kelengkapan', 'foto', 'status', 'biaya_jasa',
        'tgl_masuk', 'tgl_selesai',
    ];

    protected $casts = [
        'tgl_masuk' => 'datetime',
        'tgl_selesai' => 'datetime',
    ];

    /**
     * Membuat nomor tiket berikutnya, contoh: TFX-20261205-001.
     * Wajib dipanggil di dalam DB::transaction supaya aman dari nomor kembar.
     */
    public static function buatNoTiket(): string
    {
        $prefix = 'TFX-' . now()->format('Ymd') . '-';

        $terakhir = static::where('no_tiket', 'like', $prefix . '%')
            ->lockForUpdate()
            ->orderByDesc('no_tiket')
            ->value('no_tiket');

        $urutan = $terakhir ? ((int) substr($terakhir, -3)) + 1 : 1;

        return $prefix . str_pad((string) $urutan, 3, '0', STR_PAD_LEFT);
    }

    // Warna badge Bootstrap untuk tiap status
    public function getWarnaStatusAttribute(): string
    {
        return match ($this->status) {
            'Diterima' => 'secondary',
            'Diagnosa' => 'info',
            'Menunggu persetujuan biaya' => 'warning',
            'Dalam perbaikan' => 'primary',
            'Selesai - siap diambil' => 'success',
            'Diambil' => 'dark',
            'Dibatalkan' => 'danger',
            default => 'secondary',
        };
    }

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
        return $this->hasMany(RiwayatStatus::class, 'tiket_id')->orderBy('waktu');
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