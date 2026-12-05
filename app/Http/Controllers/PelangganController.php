<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index()
    {
        $pelanggan = Pelanggan::withCount('tiket')->orderBy('nama')->get();

        return view('pelanggan.index', compact('pelanggan'));
    }

    public function create()
    {
        return view('pelanggan.create');
    }

    public function store(Request $request)
    {
        Pelanggan::create($this->validasi($request));

        return redirect()->route('pelanggan.index')
            ->with('sukses', 'Pelanggan berhasil ditambahkan.');
    }

    public function edit(Pelanggan $pelanggan)
    {
        return view('pelanggan.edit', compact('pelanggan'));
    }

    public function update(Request $request, Pelanggan $pelanggan)
    {
        $pelanggan->update($this->validasi($request));

        return redirect()->route('pelanggan.index')
            ->with('sukses', 'Data pelanggan berhasil diperbarui.');
    }

    public function destroy(Pelanggan $pelanggan)
    {
        // Pelanggan yang sudah punya tiket tidak boleh dihapus (menjaga riwayat servis)
        if ($pelanggan->tiket()->exists()) {
            return redirect()->route('pelanggan.index')
                ->with('gagal', 'Pelanggan tidak bisa dihapus karena sudah punya tiket servis.');
        }

        $pelanggan->delete();

        return redirect()->route('pelanggan.index')
            ->with('sukses', 'Pelanggan berhasil dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'no_hp' => ['required', 'regex:/^(\+62|62|0)8[0-9]{8,12}$/'],
            'email' => ['nullable', 'email', 'max:255'],
            'alamat' => ['nullable', 'string', 'max:500'],
        ], [
            'no_hp.regex' => 'Nomor HP tidak valid. Contoh: 081234567890.',
        ]);
    }
}