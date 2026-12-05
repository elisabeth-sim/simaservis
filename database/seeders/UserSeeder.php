<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Password otomatis di-hash oleh cast 'hashed' di model User
        $akun = [
            ['Admin TeknoFix', 'admin', 'admin@teknofix.test', 'admin'],
            ['Budi Teknisi', 'teknisi1', 'teknisi1@teknofix.test', 'teknisi'],
            ['Rina Teknisi', 'teknisi2', 'teknisi2@teknofix.test', 'teknisi'],
            ['Pak Pemilik', 'pemilik', 'pemilik@teknofix.test', 'pemilik'],
        ];

        foreach ($akun as [$nama, $username, $email, $role]) {
            User::create([
                'name' => $nama,
                'username' => $username,
                'email' => $email,
                'password' => 'password',
                'role' => $role,
                'aktif' => true,
            ]);
        }
    }
}