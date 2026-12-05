<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
   public function run(): void
{
    // nama, username, email, role, password
    $akun = [
        ['Admin TeknoFix', 'admin', 'admin@teknofix.test', 'admin', 'admin1'],
        ['Budi Teknisi', 'teknisi1', 'teknisi1@teknofix.test', 'teknisi', 'password'],
        ['Rina Teknisi', 'teknisi2', 'teknisi2@teknofix.test', 'teknisi', 'password'],
        ['Pak Pemilik', 'pemilik', 'pemilik@teknofix.test', 'pemilik', 'password'],
    ];

    foreach ($akun as [$nama, $username, $email, $role, $password]) {
        User::create([
            'name' => $nama,
            'username' => $username,
            'email' => $email,
            'password' => $password,
            'role' => $role,
            'aktif' => true,
        ]);
    }
}
}