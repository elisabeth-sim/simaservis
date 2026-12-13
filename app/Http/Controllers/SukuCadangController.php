<?php

namespace App\Http\Controllers;

use App\Models\SukuCadang;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SukuCadangController extends Controller
{
    public function index()
    {
        return view('suku-cadang.index', [
            'sukuCadang' => SukuCadang::orderBy('kategori')->orderBy('nama')->get(),
            'jumlahMenipis' => SukuCadang::stokMenipis()->count(),
        ]);
    }

    public function create()
    {
        return view('suku-cadang.create');
    }

    public function store(Request $request)
    {
        SukuCadang::create($this->validasi($request));

        return redirect()->route('suku-cadang.index')
            ->with('sukses', 'Suku cadang berhasil ditambahkan.');
    }

    public function edit(SukuCadang $sukuCadang)
    {
        return view('suku-cadang.edit', compact('sukuCadang'));
    }

    public function update(Request $request, SukuCadang $sukuCadang)
    {
        $sukuCadang->update($this->validasi($request, $sukuCadang));

        return redirect()->route('suku-cadang.index')
            ->with('sukses', 'Data suku cadang berhasil diperbarui.');
    }

    public function destroy(SukuCadang $sukuCadang)
    {
        // Suku cadang yang sudah pernah dipakai tidak boleh dihapus (menjaga riwayat servis)
        if ($sukuCadang->pemakaian()->exists()) {
            return redirect()->route('suku-cadang.index')
                ->with('gagal', 'Suku cadang tidak bisa dihapus karena sudah pernah dipakai pada tiket.');
        }

        $sukuCadang->delete();

        return redirect()->route('suku-cadang.index')
            ->with('sukses', 'Suku cadang berhasil dihapus.');
    }

    private function validasi(Request $request, ?SukuCadang $sukuCadang = null): array
    {
        return $request->validate([
            'kode' => [
                'required', 'alpha_dash:ascii', 'max:30',
                Rule::unique('suku_cadang', 'kode')->ignore($sukuCadang?->id),
            ],
            'nama' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:50'],
            'stok' => ['required', 'integer', 'min:0', 'max:100000'],
            'stok_minimum' => ['required', 'integer', 'min:0', 'max:100000'],
            'harga' => ['required', 'integer', 'min:0', 'max:1000000000'],
        ], [
            'kode.unique' => 'Kode sudah dipakai.',
            'kode.alpha_dash' => 'Kode hanya boleh huruf, angka, strip, dan garis bawah (tanpa spasi).',
            'stok.min' => 'Stok tidak boleh negatif.',
            'stok_minimum.min' => 'Stok minimum tidak boleh negatif.',
            'harga.min' => 'Harga tidak boleh negatif.',
        ]);
    }
}