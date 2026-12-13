<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PenggunaController extends Controller
{
    private const PERAN = ['admin', 'teknisi', 'pemilik'];

    public function index()
    {
        return view('pengguna.index', [
            'pengguna' => User::orderBy('role')->orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('pengguna.create', ['peran' => self::PERAN]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan(), $this->pesan());
        $data['aktif'] = $request->boolean('aktif');

        // Password otomatis di-hash oleh cast 'hashed' di model User
        User::create($data);

        return redirect()->route('pengguna.index')
            ->with('sukses', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $pengguna)
    {
        return view('pengguna.edit', [
            'pengguna' => $pengguna,
            'peran' => self::PERAN,
        ]);
    }

    public function update(Request $request, User $pengguna)
    {
        $data = $request->validate($this->aturan($pengguna), $this->pesan());
        $data['aktif'] = $request->boolean('aktif');

        // Password kosong = tidak diganti
        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        // Admin tidak boleh mengubah peran atau menonaktifkan akunnya sendiri
        if ((int) $pengguna->id === (int) auth()->id()) {
            unset($data['role'], $data['aktif']);
        }

        $pengguna->update($data);

        return redirect()->route('pengguna.index')
            ->with('sukses', 'Data pengguna berhasil diperbarui.');
    }

    public function toggleAktif(User $pengguna)
    {
        if ((int) $pengguna->id === (int) auth()->id()) {
            return back()->with('gagal', 'Anda tidak bisa menonaktifkan akun sendiri.');
        }

        $pengguna->update(['aktif' => ! $pengguna->aktif]);

        return back()->with(
            'sukses',
            'Akun ' . $pengguna->name . ($pengguna->aktif ? ' diaktifkan.' : ' dinonaktifkan.')
        );
    }

    private function aturan(?User $pengguna = null): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'username' => [
                'required', 'alpha_dash:ascii', 'min:4', 'max:50',
                Rule::unique('users', 'username')->ignore($pengguna?->id),
            ],
            'email' => [
                'nullable', 'email', 'max:255',
                Rule::unique('users', 'email')->ignore($pengguna?->id),
            ],
            'role' => ['required', Rule::in(self::PERAN)],
            'password' => [$pengguna ? 'nullable' : 'required', 'string', 'min:8', 'confirmed'],
        ];
    }

    private function pesan(): array
    {
        return [
            'username.unique' => 'Username sudah dipakai.',
            'username.alpha_dash' => 'Username hanya boleh huruf, angka, strip, dan garis bawah (tanpa spasi).',
            'username.min' => 'Username minimal 4 karakter.',
            'email.unique' => 'Email sudah dipakai.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ];
    }
}