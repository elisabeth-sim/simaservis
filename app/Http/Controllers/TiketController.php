<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\RiwayatStatus;
use App\Models\TiketServis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TiketController extends Controller
{
    public function index()
    {
        $tiket = TiketServis::with(['pelanggan', 'teknisi'])
            ->orderByDesc('tgl_masuk')
            ->get();

        return view('tiket.index', compact('tiket'));
    }

    public function create()
    {
        return view('tiket.create', [
            'pelanggan' => Pelanggan::orderBy('nama')->get(),
            'jenisPerangkat' => TiketServis::JENIS_PERANGKAT,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'pelanggan_id' => ['required', 'exists:pelanggan,id'],
            'jenis_perangkat' => ['required', Rule::in(TiketServis::JENIS_PERANGKAT)],
            'merek' => ['required', 'string', 'max:50'],
            'no_seri' => ['nullable', 'string', 'max:100'],
            'keluhan' => ['required', 'string', 'max:1000'],
            'kelengkapan' => ['nullable', 'string', 'max:255'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Foto harus berformat JPG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $tiket = DB::transaction(function () use ($request, $data) {
            unset($data['foto']);

            if ($request->hasFile('foto')) {
                $data['foto'] = $request->file('foto')->store('foto-unit', 'public');
            }

            $data['no_tiket'] = TiketServis::buatNoTiket();
            $data['status'] = TiketServis::STATUS[0];
            $data['tgl_masuk'] = now();

            $tiket = TiketServis::create($data);

            // Catat status pertama di riwayat
            RiwayatStatus::create([
                'tiket_id' => $tiket->id,
                'status' => $tiket->status,
                'catatan' => 'Unit diterima',
                'user_id' => auth()->id(),
                'waktu' => now(),
            ]);

            return $tiket;
        });

        return redirect()->route('tiket.show', $tiket)
            ->with('sukses', 'Unit diterima. Nomor tiket: ' . $tiket->no_tiket);
    }

    public function show(TiketServis $tiket)
    {
        $tiket->load(['pelanggan', 'teknisi', 'riwayat.user', 'pemakaian.part']);

        return view('tiket.show', compact('tiket'));
    }
}