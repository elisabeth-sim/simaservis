<?php

namespace App\Http\Controllers;

use App\Models\PemakaianPart;
use App\Models\SukuCadang;
use App\Models\TiketServis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PemakaianPartController extends Controller
{
    // Suku cadang hanya bisa dicatat saat unit sedang diperbaiki
    private const STATUS_BOLEH = 'Dalam perbaikan';

    public function store(Request $request, TiketServis $tiket)
    {
        $this->pastikanBolehAkses($tiket);

        if ($tiket->status !== self::STATUS_BOLEH) {
            return back()->with('gagal', 'Suku cadang hanya bisa dicatat saat status "Dalam perbaikan".');
        }

        $data = $request->validate([
            'part_id' => ['required', 'exists:suku_cadang,id'],
            'jumlah' => ['required', 'integer', 'min:1', 'max:100'],
        ], [
            'part_id.required' => 'Pilih suku cadang terlebih dahulu.',
            'jumlah.min' => 'Jumlah minimal 1.',
        ]);

        DB::transaction(function () use ($tiket, $data) {
            // Kunci baris suku cadang supaya dua orang tidak mengurangi stok bersamaan
            $part = SukuCadang::lockForUpdate()->findOrFail($data['part_id']);

            if ($part->stok < $data['jumlah']) {
                throw ValidationException::withMessages([
                    'jumlah' => "Stok {$part->nama} tidak cukup (tersisa {$part->stok}).",
                ]);
            }

            $part->decrement('stok', $data['jumlah']);

            $pemakaian = PemakaianPart::where('tiket_id', $tiket->id)
                ->where('part_id', $part->id)
                ->first();

            if ($pemakaian) {
                $pemakaian->increment('jumlah', $data['jumlah']);
            } else {
                PemakaianPart::create([
                    'tiket_id' => $tiket->id,
                    'part_id' => $part->id,
                    'jumlah' => $data['jumlah'],
                    'harga_satuan' => $part->harga,
                ]);
            }
        });

        return back()->with('sukses', 'Suku cadang dicatat dan stok berkurang.');
    }

    public function destroy(TiketServis $tiket, PemakaianPart $pemakaian)
    {
        $this->pastikanBolehAkses($tiket);

        abort_if((int) $pemakaian->tiket_id !== (int) $tiket->id, 404);

        if ($tiket->status !== self::STATUS_BOLEH) {
            return back()->with('gagal', 'Pemakaian hanya bisa dihapus saat status "Dalam perbaikan".');
        }

        DB::transaction(function () use ($pemakaian) {
            // Kembalikan stok
            SukuCadang::lockForUpdate()->find($pemakaian->part_id)
                ?->increment('stok', $pemakaian->jumlah);

            $pemakaian->delete();
        });

        return back()->with('sukses', 'Pemakaian dihapus dan stok dikembalikan.');
    }

    private function pastikanBolehAkses(TiketServis $tiket): void
    {
        $user = auth()->user();

        if ($user->role === 'teknisi' && (int) $tiket->teknisi_id !== (int) $user->id) {
            abort(403, 'Tiket ini bukan tugas Anda.');
        }
    }
}