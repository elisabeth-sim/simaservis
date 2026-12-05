<?php

namespace Database\Seeders;

use App\Models\SukuCadang;
use Illuminate\Database\Seeder;

class SukuCadangSeeder extends Seeder
{
    public function run(): void
    {
        // kode, nama, kategori, stok, stok_minimum, harga
        $data = [
            ['RAM-001', 'RAM DDR4 8GB Laptop', 'RAM', 15, 5, 350000],
            ['RAM-002', 'RAM DDR4 16GB Laptop', 'RAM', 8, 5, 650000],
            ['RAM-003', 'RAM DDR3 4GB Laptop', 'RAM', 3, 5, 150000],
            ['RAM-004', 'RAM DDR4 8GB PC', 'RAM', 12, 5, 330000],
            ['SSD-001', 'SSD SATA 256GB', 'Penyimpanan', 10, 4, 450000],
            ['SSD-002', 'SSD SATA 512GB', 'Penyimpanan', 7, 4, 750000],
            ['SSD-003', 'SSD NVMe 256GB', 'Penyimpanan', 2, 4, 520000],
            ['SSD-004', 'SSD NVMe 512GB', 'Penyimpanan', 6, 4, 850000],
            ['HDD-001', 'Hardisk 500GB 2.5 inch', 'Penyimpanan', 9, 3, 400000],
            ['KBD-001', 'Keyboard Laptop Asus', 'Keyboard', 12, 4, 180000],
            ['KBD-002', 'Keyboard Laptop Acer', 'Keyboard', 4, 4, 170000],
            ['KBD-003', 'Keyboard Laptop Lenovo', 'Keyboard', 10, 4, 190000],
            ['ADP-001', 'Adaptor Laptop 65W Universal', 'Adaptor', 20, 6, 150000],
            ['ADP-002', 'Adaptor Laptop Asus 19V', 'Adaptor', 2, 5, 175000],
            ['ADP-003', 'Adaptor Printer 24V', 'Adaptor', 8, 3, 120000],
            ['BAT-001', 'Baterai Laptop Universal', 'Baterai', 9, 4, 300000],
            ['FAN-001', 'Kipas Prosesor Laptop', 'Pendingin', 14, 5, 85000],
            ['PST-001', 'Thermal Paste', 'Pendingin', 25, 10, 35000],
            ['LCD-001', 'Layar LCD Laptop 14 inch', 'Layar', 5, 3, 900000],
            ['TNT-001', 'Tinta Printer Set 4 Warna', 'Printer', 18, 6, 95000],
        ];

        foreach ($data as [$kode, $nama, $kategori, $stok, $min, $harga]) {
            SukuCadang::create([
                'kode' => $kode,
                'nama' => $nama,
                'kategori' => $kategori,
                'stok' => $stok,
                'stok_minimum' => $min,
                'harga' => $harga,
            ]);
        }
    }
}