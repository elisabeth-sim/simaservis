# SIMASERVIS

Sistem Informasi Manajemen Servis Perangkat Komputer untuk TeknoFix Medan (studi kasus fiktif).
Proyek akhir Pemrograman Web, D3 Teknik Komputer.

**URL aplikasi:** (isi setelah deploy)
URL aplikasi online: https://simaservis-production.up.railway.app (akun uji: admin / admin1)

## Fitur
- Login dengan 3 peran: admin, teknisi, pemilik; halaman publik cek status tanpa login
- Kelola pengguna, pelanggan, penerimaan unit (foto), nomor tiket otomatis
- Status tiket berurutan dengan riwayat; penugasan teknisi
- Suku cadang: stok berkurang otomatis, peringatan stok minimum
- Biaya, pembayaran, nota cetak; dashboard; laporan dengan ekspor Excel dan cetak PDF
- REST API: `GET /api/tiket/{no_tiket}`, `GET /api/suku-cadang`, `POST /api/tiket/{id}/status` (token Sanctum)
- Fitur pengembangan: **P2** QR code pada nota, **P5** unit testing PHPUnit

## Teknologi
PHP 8.3, Laravel 13, MySQL, Bootstrap 5, DataTables, Chart.js, PhpSpreadsheet.

## Instalasi
```bash
git clone https://github.com/elisabeth-sim/simaservis.git
cd simaservis
composer install
copy .env.example .env
php artisan key:generate
```
Buat database `simaservis`, atur `DB_CONNECTION=mysql` dan `DB_*` di `.env`, lalu:
```bash
php artisan storage:link
php artisan migrate:fresh --seed
php artisan serve
```
Alternatif tanpa seeder: impor `docs/simaservis.sql`.

## Akun uji
| Peran | Username | Password |
|---|---|---|
| Admin | admin | admin1 |
| Teknisi | teknisi1, teknisi2 | password |
| Pemilik | pemilik | password |

## Pengujian
`php artisan test` (memakai SQLite di memori; perlu ekstensi `pdo_sqlite`).

## Dokumentasi
- [ERD](docs/erd.md)
- [Use case](docs/usecase.md)
- [Koleksi Postman](docs/postman_collection.json)
- [SQL](docs/simaservis.sql)

## Pembagian tugas
| Anggota | Tugas |
|---|---|
| Elisabeth Simanjuntak | Seluruh kode aplikasi |
| (nama anggota 2) | (isi sesuai yang benar-benar dikerjakan) |
| (nama anggota 3) | (isi sesuai yang benar-benar dikerjakan) |

## Penggunaan AI generatif
| Bagian | Bantuan AI (Claude) | Prompt utama |
|---|---|---|
| Persiapan dan Git | Langkah instalasi dan push | "kasih aku langkah2 pengerjaannya" |
| Database | Migrasi, model, relasi, seeder | "buatkan migrasi 7 tabel SIMASERVIS" |
| Fitur F01-F12 | Controller, view, validasi, alur status | "lanjutkan login dan role", "lanjut F03" dst. |
| Finalisasi | Unit test, QR code nota, README, ERD, use case, Postman, SQL | "lanjutkan lagi sampe web nya siap" |
