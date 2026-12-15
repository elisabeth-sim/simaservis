<?php

namespace Database\Seeders;

use App\Models\Pelanggan;
use App\Models\PemakaianPart;
use App\Models\Pembayaran;
use App\Models\RiwayatStatus;
use App\Models\SukuCadang;
use App\Models\TiketServis;
use App\Models\User;
use Illuminate\Database\Seeder;

class TiketSeeder extends Seeder
{
    public function run(): void
    {
        // Jumlah tiket: bawaan 30, bisa diubah lewat variabel SEED_TIKET
        $jumlah = (int) env('SEED_TIKET', 30);

        $admin = User::where('role', 'admin')->first();
        $teknisi = User::where('role', 'teknisi')->get();
        $pelangganIds = Pelanggan::pluck('id')->all();

        if (! $admin || $teknisi->isEmpty() || empty($pelangganIds)) {
            $this->command?->error('Akun admin, teknisi, dan pelanggan harus ada dulu. Jalankan: php artisan migrate:fresh --seed');

            return;
        }

        $perangkat = [
            'Laptop' => ['Asus', 'Acer', 'Lenovo', 'HP', 'Dell'],
            'PC' => ['Rakitan', 'HP', 'Dell'],
            'Printer' => ['Epson', 'Canon', 'HP'],
            'Router' => ['TP-Link', 'Mikrotik', 'D-Link'],
        ];
        $keluhan = [
            'Tidak bisa menyala',
            'Layar blank atau bergaris',
            'Sangat lambat dan sering hang',
            'Overheat dan kipas berisik',
            'Baterai cepat habis',
            'Keyboard tidak berfungsi',
            'Tidak bisa mencetak',
            'Tidak terhubung ke jaringan',
        ];
        $kelengkapan = ['Charger', 'Charger, tas', 'Unit saja', 'Kabel power', 'Kabel power, kabel USB'];
        $biayaJasa = [50000, 75000, 100000, 150000, 200000, 250000];
        $metode = ['Tunai', 'Transfer', 'QRIS'];

        // Jangan sampai waktu di masa depan
        $batasi = fn ($waktu) => $waktu->gt(now()) ? now() : $waktu;

        // Tanggal masuk acak dalam 60 hari terakhir, diurutkan agar nomor tiket berurutan
        $tanggal = [];
        for ($i = 0; $i < $jumlah; $i++) {
            $tanggal[] = now()->subDays(rand(0, 60))->setTime(rand(8, 16), rand(0, 59), 0);
        }
        usort($tanggal, fn ($a, $b) => $a->timestamp <=> $b->timestamp);

        $urutan = [];

        foreach ($tanggal as $tglMasuk) {
            // Nomor tiket: TFX-20261203-001, melanjutkan nomor yang sudah ada di hari itu
            $kode = $tglMasuk->format('Ymd');
            $prefix = 'TFX-' . $kode . '-';

            if (! isset($urutan[$kode])) {
                $terakhir = TiketServis::where('no_tiket', 'like', $prefix . '%')
                    ->orderByDesc('no_tiket')
                    ->value('no_tiket');
                $urutan[$kode] = $terakhir ? (int) substr($terakhir, -3) : 0;
            }

            $urutan[$kode]++;
            $noTiket = $prefix . str_pad((string) $urutan[$kode], 3, '0', STR_PAD_LEFT);

            $jenis = array_rand($perangkat);
            $merek = $perangkat[$jenis][array_rand($perangkat[$jenis])];

            // Tentukan sampai status mana tiket ini berjalan
            $lama = $tglMasuk->lt(now()->subDays(14));
            $indeks = $lama ? (rand(1, 10) <= 8 ? 5 : rand(3, 4)) : rand(0, 4);
            $alur = array_slice(TiketServis::STATUS, 0, $indeks + 1);

            $batal = rand(1, 15) === 1;
            if ($batal) {
                $alur = array_slice(TiketServis::STATUS, 0, rand(1, 3));
                $alur[] = 'Dibatalkan';
            }

            $statusAkhir = end($alur);
            $teknisiDipilih = count($alur) > 1 ? $teknisi->random() : null;
            $biaya = (! $batal && $indeks >= 2) ? $biayaJasa[array_rand($biayaJasa)] : 0;
            $selesai = ! $batal && $indeks >= 4;

            $tiket = TiketServis::create([
                'no_tiket' => $noTiket,
                'pelanggan_id' => $pelangganIds[array_rand($pelangganIds)],
                'teknisi_id' => $teknisiDipilih?->id,
                'jenis_perangkat' => $jenis,
                'merek' => $merek,
                'no_seri' => strtoupper(fake()->bothify('SN-????-######')),
                'keluhan' => $keluhan[array_rand($keluhan)],
                'kelengkapan' => $kelengkapan[array_rand($kelengkapan)],
                'status' => $statusAkhir,
                'biaya_jasa' => $biaya,
                'tgl_masuk' => $tglMasuk,
                'tgl_selesai' => $selesai ? $batasi($tglMasuk->copy()->addHours(rand(6, 72))) : null,
            ]);

            // Riwayat status
            foreach ($alur as $n => $status) {
                $olehAdmin = $n === 0 || ! $teknisiDipilih || in_array($status, ['Diambil', 'Dibatalkan']);

                RiwayatStatus::create([
                    'tiket_id' => $tiket->id,
                    'status' => $status,
                    'catatan' => 'Status diubah menjadi ' . $status,
                    'user_id' => $olehAdmin ? $admin->id : $teknisiDipilih->id,
                    'waktu' => $batasi($tglMasuk->copy()->addHours($n * 5)),
                ]);
            }

            // Suku cadang dipakai mulai tahap "Dalam perbaikan"
            $totalPart = 0;
            if (! $batal && $indeks >= 3) {
                foreach (SukuCadang::inRandomOrder()->limit(rand(1, 2))->get() as $part) {
                    if ($part->stok < 1) {
                        continue;
                    }
                    $part->decrement('stok');
                    PemakaianPart::create([
                        'tiket_id' => $tiket->id,
                        'part_id' => $part->id,
                        'jumlah' => 1,
                        'harga_satuan' => $part->harga,
                    ]);
                    $totalPart += $part->harga;
                }
            }

            // Pembayaran hanya untuk unit yang sudah diambil
            if ($statusAkhir === 'Diambil') {
                Pembayaran::create([
                    'tiket_id' => $tiket->id,
                    'total' => $biaya + $totalPart,
                    'metode' => $metode[array_rand($metode)],
                    'tgl_bayar' => $batasi($tglMasuk->copy()->addHours(count($alur) * 5)),
                ]);
            }
        }

        $this->command?->info("Selesai: {$jumlah} tiket dibuat.");
    }
}