<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\RiwayatStatus;
use App\Models\SukuCadang;
use App\Models\TiketServis;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TiketController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $query = TiketServis::with(['pelanggan', 'teknisi'])->orderByDesc('tgl_masuk');

        // Teknisi hanya melihat tiket yang ditugaskan kepadanya
        if ($user->role === 'teknisi') {
            $query->where('teknisi_id', $user->id);
        }

        return view('tiket.index', ['tiket' => $query->get()]);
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
        $this->pastikanBolehAkses($tiket);

        $user = auth()->user();
        $tiket->load(['pelanggan', 'teknisi', 'riwayat.user', 'pemakaian.part']);

        // Suku cadang hanya bisa dicatat saat unit sedang diperbaiki
        $bolehCatatPart = $tiket->status === 'Dalam perbaikan';

        return view('tiket.show', [
            'tiket' => $tiket,
            'statusTujuan' => $tiket->statusTujuan($user),
            'daftarTeknisi' => $user->role === 'admin'
                ? User::where('role', 'teknisi')->where('aktif', true)->orderBy('name')->get()
                : collect(),
            'bolehCatatPart' => $bolehCatatPart,
            'daftarPart' => $bolehCatatPart
                ? SukuCadang::where('stok', '>', 0)->orderBy('nama')->get()
                : collect(),
        ]);
    }

    // Khusus admin: tugaskan atau ganti teknisi
    public function tugaskan(Request $request, TiketServis $tiket)
    {
        $data = $request->validate([
            'teknisi_id' => [
                'required',
                Rule::exists('users', 'id')->where('role', 'teknisi')->where('aktif', true),
            ],
        ]);

        if (in_array($tiket->status, ['Diambil', 'Dibatalkan'], true)) {
            return back()->with('gagal', 'Tiket sudah ditutup, teknisi tidak bisa diubah.');
        }

        $teknisi = User::findOrFail($data['teknisi_id']);
        $tiket->update(['teknisi_id' => $teknisi->id]);

        RiwayatStatus::create([
            'tiket_id' => $tiket->id,
            'status' => $tiket->status,
            'catatan' => 'Tiket ditugaskan ke ' . $teknisi->name,
            'user_id' => auth()->id(),
            'waktu' => now(),
        ]);

        return back()->with('sukses', 'Tiket ditugaskan ke ' . $teknisi->name . '.');
    }

    public function ubahStatus(Request $request, TiketServis $tiket)
    {
        $this->pastikanBolehAkses($tiket);

        $user = $request->user();
        $diizinkan = $tiket->statusTujuan($user);

        $data = $request->validate([
            'status' => ['required', Rule::in($diizinkan)],
            'catatan' => [
                Rule::requiredIf(in_array($request->input('status'), ['Menunggu persetujuan biaya', 'Dibatalkan'], true)),
                'nullable', 'string', 'max:500',
            ],
        ], [
            'status.in' => 'Perubahan status tidak diizinkan. Status harus berurutan.',
            'catatan.required' => 'Catatan wajib diisi untuk status ini.',
        ]);

        if ($data['status'] !== 'Dibatalkan' && ! $tiket->teknisi_id) {
            return back()->with('gagal', 'Tugaskan teknisi terlebih dahulu sebelum mengubah status.');
        }

                if ($data['status'] === 'Menunggu persetujuan biaya' && (int) $tiket->biaya_jasa <= 0) {
            return back()->with('gagal', 'Isi biaya jasa terlebih dahulu sebelum meminta persetujuan biaya.');
        }

        $tiket->ubahStatus($data['status'], $data['catatan'] ?? null, $user->id);

        return back()->with('sukses', 'Status diubah menjadi ' . $data['status'] . '.');
    }

    private function pastikanBolehAkses(TiketServis $tiket): void
    {
        $user = auth()->user();

        if ($user->role === 'teknisi' && (int) $tiket->teknisi_id !== (int) $user->id) {
            abort(403, 'Tiket ini bukan tugas Anda.');
        }
    }
}