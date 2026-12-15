# SIMASERVIS

Sistem Informasi Manajemen Servis Perangkat Komputer untuk TeknoFix Medan (studi kasus fiktif).
Proyek akhir Pemrograman Web, D3 Teknik Komputer.

**URL aplikasi:** 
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
| Teknisi | teknisi1, teknisi2 | rinateknisi |
| Pemilik | pemilik | elisabeth |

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
| Elisabeth Simanjuntak | Deploy, dan pengujian; presentasi proses bisnis |
| Ramos Joan Ekklesia | Rancangan database (ERD dan relasi tabel) |
| Riand Edrisyah Putra Sianturi | backend (routing, controller, keamanan, REST API) |

## Penggunaan AI generatif

AI (Claude) dipakai sebagai asisten. Penulis menjalankan, menguji, memperbaiki masalah dan mempelajari kode yang dihasilkan.

| Bagian | Bantuan AI | Yang dikerjakan sendiri |
|---|---|---|
| Rancangan dan Git | Usulan langkah kerja dan struktur proyek | Membuat repositori, mengatur Git dan Laragon, memilih alur kerja |
| Database | Contoh migrasi, model, relasi, seeder | Menjalankan migrasi dan seeder, memeriksa tabel dan relasi di HeidiSQL |
| Fitur F01-F12 | Contoh controller, view, validasi, alur status | Menjalankan dan menguji tiap fitur, menyesuaikan dengan studi kasus, memperbaiki error |
| Finalisasi | Unit test, QR nota, README, ERD, use case, Postman, SQL | Mengaktifkan ekstensi PHP, memasang pustaka Excel, menjalankan uji, commit dan push |
| Deployment | Panduan langkah di Railway | Membuat akun, mengatur variabel, mengisi database, memeriksa hasil |

Prompt utama: "kasih aku langkah2 pengerjaannya", "buatkan migrasi 7 tabel SIMASERVIS", "lanjutkan login dan role", "lanjutkan lagi sampe web nya siap".