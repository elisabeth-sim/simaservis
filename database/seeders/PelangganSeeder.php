<?php

namespace Database\Seeders;

use App\Models\Pelanggan;
use Illuminate\Database\Seeder;

class PelangganSeeder extends Seeder
{
    public function run(): void
    {
        $faker = fake('id_ID');

        for ($i = 0; $i < 15; $i++) {
            Pelanggan::create([
                'nama' => $faker->name(),
                'no_hp' => '08' . $faker->numerify('##########'),
                'email' => $faker->boolean(60) ? $faker->unique()->safeEmail() : null,
                'alamat' => $faker->streetAddress() . ', Medan',
            ]);
        }
    }
}