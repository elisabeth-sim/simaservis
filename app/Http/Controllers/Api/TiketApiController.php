<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TiketServis;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TiketApiController extends Controller
{
    // Publik: hanya data yang aman ditampilkan ke pelanggan
    public function show(string $noTiket)
    {
        $noTiket = strtoupper(trim($noTiket));

        $tiket = TiketServis::with('riwayat')->where('no_tiket', $noTiket)->first();

        if (! $tiket) {
            return response()->json(['message' => 'Nomor tiket tidak ditemukan.'], 404);
        }

        return response()->json([
            'data' => [
                'no_tiket' => $tiket->no_tiket,
                'status' => $tiket->status,
                'perangkat' => $tiket->jenis_perangkat . ' ' . $tiket->merek,
                'tgl_masuk' => $tiket->tgl_masuk->format('Y-m-d H:i'),
                'tgl_selesai' => $tiket->tgl_selesai?->format('Y-m-d H:i'),
                'riwayat' => $tiket->riwayat->map(fn ($r) => [
                    'status' => $r->status,
                    'waktu' => $r->waktu->format('Y-m-d H:i'),
                ])->values(),
            ],
        ]);
    }

    // Perlu token: admin dan teknisi
    public function ubahStatus(Request $request, TiketServis $tiket)
    {
        $user = $request->user();

        if (! in_array($user->role, ['admin', 'teknisi'], true)) {
            return response()->json(['message' => 'Peran Anda tidak boleh mengubah status.'], 403);
        }

        if ($user->role === 'teknisi' && (int) $tiket->teknisi_id !== (int) $user->id) {
            return response()->json(['message' => 'Tiket ini bukan tugas Anda.'], 403);
        }

        $data = $request->validate([
            'status' => ['required', Rule::in($tiket->statusTujuan($user))],
            'catatan' => [
                Rule::requiredIf(in_array($request->input('status'), ['Menunggu persetujuan biaya', 'Dibatalkan'], true)),
                'nullable', 'string', 'max:500',
            ],
        ], [
            'status.in' => 'Perubahan status tidak diizinkan. Status harus berurutan.',
            'catatan.required' => 'Catatan wajib diisi untuk status ini.',
        ]);

        if ($data['status'] !== 'Dibatalkan' && ! $tiket->teknisi_id) {
            return response()->json(['message' => 'Tiket belum ditugaskan ke teknisi.'], 422);
        }

        if ($data['status'] === 'Menunggu persetujuan biaya' && (int) $tiket->biaya_jasa <= 0) {
            return response()->json(['message' => 'Isi biaya jasa terlebih dahulu.'], 422);
        }

        $tiket->ubahStatus($data['status'], $data['catatan'] ?? null, $user->id);

        return response()->json([
            'message' => 'Status diubah.',
            'data' => [
                'no_tiket' => $tiket->no_tiket,
                'status' => $tiket->status,
            ],
        ]);
    }
}