<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\RiwayatStatus;
use App\Models\TiketServis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PembayaranController extends Controller
{
    private const METODE = ['Tunai', 'Transfer', 'QRIS'];

    // Biaya jasa hanya boleh diubah sebelum unit diambil
    private const STATUS_BIAYA_BOLEH = [
        'Diagnosa',
        'Menunggu persetujuan biaya',
        'Dalam perbaikan',
        'Selesai - siap diambil',
    ];

    // Admin dan teknisi (teknisi hanya tiket miliknya)
    public function ubahBiaya(Request $request, TiketServis $tiket)
    {
        $this->pastikanBolehAkses($tiket);

        if (! in_array($tiket->status, self::STATUS_BIAYA_BOLEH, true)) {
            return back()->with('gagal', 'Biaya jasa tidak bisa diubah pada status ini.');
        }

        $data = $request->validate([
            'biaya_jasa' => ['required', 'integer', 'min:0', 'max:10000000'],
        ], [
            'biaya_jasa.min' => 'Biaya tidak boleh negatif.',
            'biaya_jasa.integer' => 'Biaya harus berupa angka tanpa titik atau koma.',
        ]);

        DB::transaction(function () use ($tiket, $data) {
            $tiket->update(['biaya_jasa' => $data['biaya_jasa']]);

            // Perubahan biaya dicatat di riwayat supaya bisa ditelusuri
            RiwayatStatus::create([
                'tiket_id' => $tiket->id,
                'status' => $tiket->status,
                'catatan' => 'Biaya jasa diubah menjadi Rp ' . number_format($data['biaya_jasa'], 0, ',', '.'),
                'user_id' => auth()->id(),
                'waktu' => now(),
            ]);
        });

        return back()->with('sukses', 'Biaya jasa disimpan.');
    }

    // Khusus admin: catat pembayaran sekaligus serahkan unit
    public function bayar(Request $request, TiketServis $tiket)
    {
        if ($tiket->status !== 'Selesai - siap diambil') {
            return back()->with('gagal', 'Pembayaran hanya bisa dicatat saat status "Selesai - siap diambil".');
        }

        if ($tiket->pembayaran()->exists()) {
            return back()->with('gagal', 'Tiket ini sudah dibayar.');
        }

        $data = $request->validate([
            'metode' => ['required', Rule::in(self::METODE)],
        ]);

        DB::transaction(function () use ($tiket, $data) {
            $total = $tiket->total_biaya;

            Pembayaran::create([
                'tiket_id' => $tiket->id,
                'total' => $total,
                'metode' => $data['metode'],
                'tgl_bayar' => now(),
            ]);

            $tiket->ubahStatus(
                'Diambil',
                'Dibayar via ' . $data['metode'] . ', total Rp ' . number_format($total, 0, ',', '.'),
                auth()->id()
            );
        });

        return redirect()->route('tiket.nota', $tiket)
            ->with('sukses', 'Pembayaran dicatat dan unit diserahkan. Silakan cetak nota.');
    }

    // Khusus admin: halaman nota untuk dicetak
    public function nota(TiketServis $tiket)
    {
        $tiket->load(['pelanggan', 'teknisi', 'pemakaian.part', 'pembayaran']);

        return view('tiket.nota', compact('tiket'));
    }

    private function pastikanBolehAkses(TiketServis $tiket): void
    {
        $user = auth()->user();

        if ($user->role === 'teknisi' && (int) $tiket->teknisi_id !== (int) $user->id) {
            abort(403, 'Tiket ini bukan tugas Anda.');
        }
    }
}