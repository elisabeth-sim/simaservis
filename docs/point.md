# Progres Proyek SIMASERVIS

## STATUS TERBARU (15 Des 2026) - dikumpulkan 16 Des

Salin bagian ini ke chat baru untuk melanjutkan.

- Repo: https://github.com/elisabeth-sim/simaservis (Laravel 13, MySQL). Dikerjakan Elisabeth sendiri.
- F01-F12 dan REST API sudah dikodekan. Uji performa 1.000+ tiket lolos (server di bawah 0,2 detik).
- Sesi ini menambah: hapus rute uji, trustProxies, QR nota (P2), 12 uji PHPUnit (P5), README, docs/ (ERD, use case, Postman, SQL).
- MASALAH: PhpSpreadsheet belum tercatat di composer.json repo, jadi Ekspor Excel error. Wajib: `composer require phpoffice/phpspreadsheet`.
- Uji otomatis: 11 dari 12 lulus; 1 gagal hanya karena pustaka di atas. Sebagian skenario black-box tetap harus dicoba manual di browser.

### Urutan kerja sekarang
1. [ ] Ekstrak simaservis-final.zip ke C:\\laragon\\www\\simaservis (timpa file)
2. [ ] composer require phpoffice/phpspreadsheet (kalau gagal, aktifkan ekstensi gd dan zip)
3. [ ] php artisan test (harus 12 lulus untuk SimaservisTest)
4. [ ] Coba di browser: Ekspor Excel, nota + QR, terima unit dengan foto
5. [ ] git add . && git commit && git push
6. [ ] Deploy Railway (langkah di bawah), isi URL di README
7. [ ] Tambah dosen sebagai collaborator
8. [ ] Laporan (maks. 25 halaman) + screenshot - minta dibuatkan draf
9. [ ] Video (3 orang, wajah tampak) - cek tenggat ke dosen (pesan 14 Des: sebelum UAS)

### Deploy Railway (ada masa coba gratis, berbayar mulai 5 USD/bulan)
1. railway.com > login GitHub > New Project > Deploy from GitHub repo > simaservis
2. Di project: + New > Database > MySQL
3. Service web > Variables:
   APP_KEY=(hasil: php artisan key:generate --show)
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://(domain dari Railway)
   DB_CONNECTION=mysql
   DB_HOST=${{MySQL.MYSQLHOST}}
   DB_PORT=${{MySQL.MYSQLPORT}}
   DB_DATABASE=${{MySQL.MYSQLDATABASE}}
   DB_USERNAME=${{MySQL.MYSQLUSER}}
   DB_PASSWORD=${{MySQL.MYSQLPASSWORD}}
4. Isi database: di service MySQL ambil data koneksi publik, sambungkan HeidiSQL, File > Run SQL file > docs/simaservis.sql
5. Web > Settings > Networking > Generate Domain
6. Buka URL, login, ganti password akun uji kalau perlu (lalu samakan README)
Catatan: foto unit yang diunggah hilang saat deploy ulang (penyimpanan sementara).

---

# Arsip catatan sebelumnya

Cara pakai: ubah `[ ]` menjadi `[x]` kalau sudah selesai, lalu commit file ini ke GitHub.

**Stack:** Laravel 11 + MySQL + Bootstrap 5
**Repo:** https://github.com/elisabeth-sim/simaservis
**Target:** Minggu 14 (mulai) sampai Minggu 16 (presentasi)

---

## Konteks untuk melanjutkan di akun/chat lain

Salin bagian ini ke chat baru supaya diskusi bisa lanjut.

- Proyek: SIMASERVIS (sistem informasi manajemen servis perangkat komputer), tugas akhir Pemrograman Web D3 Teknik Komputer, waktu kerja tinggal sekitar 3 minggu.
- Lingkungan: Windows, Laragon (PHP 8.3, Apache, MySQL 8.4.3), HeidiSQL, VS Code, Git Bash, Postman. XAMPP jangan dipakai bersamaan (port bentrok).
- Lokasi proyek: `C:\laragon\www\simaservis`
- GitHub: `elisabeth-sim/simaservis` (branch `main`, sudah ter-push)
- Database MySQL: `simaservis`, user `root`, password kosong, host `127.0.0.1`, port `3306`
- `.env` sudah memakai `DB_CONNECTION=mysql` (bukan sqlite)
- Terminal yang dipakai: terminal Laragon (prompt `λ`)
- Migrasi: SEMUA 9 migrasi sukses (`migrate:fresh` DONE), 7 tabel SIMASERVIS sudah ada di database.
- Masalah terakhir: tidak ada (error Schema::create ganda sudah diperbaiki).
- Langkah berikutnya: F12 laporan (PhpSpreadsheet + halaman cetak), lalu uji performa 1.000 tiket, README + catatan AI, gambar ERD dan use case, tes black-box semua baris, deploy ke hosting publik, laporan, video 3 orang.
- Status terakhir: file login (AuthController, CekRole, view, routes) sudah dibuat, tinggal memperbaiki `bootstrap/app.php` lalu tes `php artisan serve`.

---

## Ringkasan progres (7 Des 2026, bahasa sederhana)

Sudah jadi dan sudah dites:
- Persiapan, repo GitHub, proyek Laravel, database MySQL dengan 7 tabel dan relasinya
- Data contoh otomatis (4 akun, 15 pelanggan, 20 suku cadang, 30 tiket)
- F01 login dan logout, 3 peran (admin, teknisi, pemilik), tampilan dasar yang responsif
- F03 kelola pelanggan

Sudah dikodekan, tesnya belum dijalankan:
- F02 kelola pengguna (tambah, ubah, nonaktifkan akun)
- F04 terima unit servis (form, foto, daftar tiket, detail)
- F05 nomor tiket otomatis (TFX-tanggal-urut)
- F06 tugaskan teknisi dan ubah status tiket berurutan

Belum dikerjakan:
- F07 stok suku cadang (stok berkurang otomatis), F08 peringatan stok minimum
- F09 biaya dan cetak nota, F10 halaman cek status publik
- F11 dashboard, F12 laporan dan ekspor Excel/PDF
- REST API (3 endpoint), deploy online, gambar ERD, README, laporan, video demo

Perkiraan: 6 dari 12 fitur wajib sudah dikodekan (F01 sampai F06), 2 di antaranya sudah dites (F01, F03).

Usulan pembagian untuk teman: B mengerjakan stok (F07, F08) dan dashboard (F11); C mengerjakan nota (F09), halaman publik (F10), REST API, dan laporan (F12). Sesuaikan dengan kesepakatan kelompok.

---

## Cara menjalankan aplikasi di laptop

1. Buka Laragon, klik Mulai Semua (Apache dan MySQL menyala). Pastikan XAMPP tidak terbuka.
2. Buka terminal Laragon, masuk ke folder proyek: `cd C:\laragon\www\simaservis`
3. Jalankan: `php artisan serve` (biarkan terminal ini tetap terbuka, jangan Ctrl + C).
4. Buka browser, ketik alamat `http://127.0.0.1:8000`
5. Login dengan akun uji (admin / admin1). Berhenti dengan Ctrl + C di terminal tadi.

## Fase 0: Persiapan

- [x] Install Laragon (Apache + MySQL jalan, PHP 8.3)
- [x] Install Git
- [x] Install VS Code
- [x] Siapkan Postman
- [x] Buat repo GitHub `simaservis`
- [x] Buat project Laravel (`composer create-project laravel/laravel simaservis`)
- [x] Commit pertama dan push ke GitHub
- [ ] Cek `php artisan serve` jalan (halaman Laravel muncul)
- [x] Tambahkan teman sekelompok sebagai collaborator (undangan dikirim, tunggu mereka menerima)
- [ ] Tambahkan dosen sebagai collaborator
- [ ] Semua anggota sudah clone repo dan `composer install`

## Fase 1: Fondasi (hari 1-3)

- [x] Buat database `simaservis` di HeidiSQL
- [x] Atur koneksi database di `.env`
- [x] `php artisan migrate` terhubung ke MySQL (3 tabel bawaan terbentuk)
- [ ] Gambar ERD (draw.io) (kode Mermaid sudah ada di bagian "ERD" di bawah, tinggal paste dan export PNG)
- [x] Migrasi tabel `users` (kolom `username`, `role`, `aktif`)
- [x] Migrasi tabel `pelanggan`
- [x] Migrasi tabel `suku_cadang`
- [x] Migrasi tabel `tiket_servis`
- [x] Migrasi tabel `riwayat_status`
- [x] Migrasi tabel `pemakaian_part`
- [x] Migrasi tabel `pembayaran`
- [x] `php artisan migrate:fresh` sukses semua (9 baris DONE)
- [x] Model dan relasi semua tabel (tes tinker: Pelanggan::count() = 0, OK)
- [x] Seeder: 1 admin, 2 teknisi, 1 pemilik
- [x] Seeder: 20 suku cadang (+ 15 pelanggan)
- [x] Seeder: 30 tiket (lengkap dengan riwayat, pemakaian part, pembayaran)
- [x] Autentikasi login pakai username, dibuat sendiri tanpa Breeze
- [x] Middleware role `CekRole` (alias `role`, abort 403 kalau tidak berhak)
- [x] Layout utama Bootstrap 5 via CDN (navbar responsif; menu per role menyusul)
- [ ] Push fondasi ke GitHub, anggota lain pull

## Fase 2: Fitur wajib

- [x] **F01** Login dan logout dengan session, password di-hash (cast `hashed`)
- [ ] **F02** Manajemen pengguna dan peran (file sudah terpasang semua; tinggal tes baris 35-43 lalu commit "Tambah manajemen pengguna dan peran")
- [x] **F03** CRUD pelanggan (khusus admin, DataTables, validasi klien dan server)
- [x] **F04** Penerimaan unit (jenis, merek, no seri, keluhan, kelengkapan, foto) (kode selesai, tes black-box belum dicatat)
- [x] **F05** Nomor tiket otomatis (`TFX-20261203-001`) (kode selesai, tes black-box belum dicatat)
- [ ] **F06** Penugasan teknisi dan update status + catatan + waktu (kode lengkap dikirim: model, menu, tiket/index, TiketController, routes/web.php, tiket/show; tinggal dipasang dan dites, baris uji 24-34)
- [ ] **F07** CRUD suku cadang, stok berkurang otomatis (DB transaction) (tahap 1 CRUD admin SELESAI dan berjalan; SEDANG DIKERJAKAN tahap 2: PemakaianPartController, rute tiket.part.*, show() di TiketController, tiket/show; hanya saat status Dalam perbaikan, ada hapus yang mengembalikan stok)
- [x] **F08** Peringatan stok minimum di dashboard (terpasang dan berjalan)
- [x] **F09** Hitung biaya dan cetak nota (kode terpasang; tes baris 63-71 belum dicatat)
- [ ] **F10** Halaman publik cek status dengan nomor tiket (SEDANG DIKERJAKAN: CekStatusController, view cek-status yang memanggil GET /api/tiket/{no_tiket}, rute / tanpa login; hanya status, perangkat, tanggal, riwayat status tanpa data pribadi)
- [x] **F11** Dashboard (unit masuk, unit selesai, pendapatan bulan ini) (terpasang dan berjalan)
- [ ] **F12** Laporan per periode: pendapatan, jumlah servis per teknisi; ekspor Excel/PDF (SEDANG DIKERJAKAN: composer require phpoffice/phpspreadsheet, LaporanController (index, cetak, excel), view laporan/index dan laporan/cetak, menu Laporan untuk admin dan pemilik; PDF lewat halaman cetak, Simpan sebagai PDF di browser)

Alur status tiket (harus berurutan):
Diterima > Diagnosa > Menunggu persetujuan biaya > Dalam perbaikan > Selesai (siap diambil) > Diambil / Dibatalkan

## REST API

- [ ] `GET /api/tiket/{no_tiket}` (publik, throttle, tanpa data pribadi)
- [ ] `GET /api/suku-cadang`
- [ ] `POST /api/tiket/{id}/status` (pakai token, Sanctum)
- [ ] Ketiganya sudah dites di Postman
Urutan permintaan Postman (Postman Desktop, atau Postman web dengan Desktop Agent; header Accept: application/json):
1. POST http://127.0.0.1:8000/api/login, body JSON {"username":"teknisi1","password":"password"} lalu salin token
2. GET http://127.0.0.1:8000/api/tiket/TFX-... (tanpa token)
3. GET http://127.0.0.1:8000/api/suku-cadang (tanpa token)
4. POST http://127.0.0.1:8000/api/tiket/{id}/status dengan header Authorization: Bearer <token>, body JSON {"status":"Diagnosa","catatan":"..."}
Simpan koleksi Postman ke folder docs di repo.


## Keamanan

- [ ] Tidak ada query mentah (pakai Eloquent / prepared statement)
- [ ] Output di-escape (`{{ }}`, tidak pakai `{!! !!}`)
- [ ] CSRF token di semua form
- [ ] Validasi input di sisi server
- [ ] Validasi input di sisi klien
- [ ] Tes akses URL role lain (harus ditolak)
- [ ] Tes input `<script>` (tidak boleh jalan)

## UI/UX

- [ ] Tampilan responsif di ponsel dan desktop
- [ ] Tampilan konsisten di semua halaman
- [ ] DataTables di tabel tiket, pelanggan, stok
- [ ] Chart.js di dashboard

## Fitur pengembangan (opsional, maksimal 2)

- [ ] P2 QR code di nota (+5, paling mudah)
- [ ] P5 Unit testing PHPUnit, 10 kasus uji (+5)
- [ ] P1 Notifikasi WA/e-mail (+10)
- [ ] P3 Pemindai barcode (+10)
- [ ] P4 Mode PWA (+10)

## Deployment

- [ ] Pilih hosting (kampus / InfinityFree / Railway / Render)
- [ ] Deploy versi awal
- [ ] URL publik aktif
- [ ] Deploy ulang versi final

## Luaran yang dikumpulkan

- [ ] README (deskripsi, cara instalasi, akun uji, pembagian tugas)
- [ ] Catatan penggunaan AI di README (bagian apa + prompt utama)
- [ ] File SQL (struktur + 30 tiket + 20 suku cadang)
- [ ] Laporan proyek (maks. 25 halaman)
  - [ ] Analisis kebutuhan
  - [ ] ERD
  - [ ] Desain antarmuka (screenshot)
  - [ ] Implementasi
  - [ ] Tabel pengujian black-box
- [ ] Video penjelasan di YouTube: 3 orang bergantian menjelaskan (proses bisnis, database, backend), wajah penjelas harus tampak (info dosen 14 Des 2026; dokumen awal: 5-8 menit, unlisted)
- [ ] Latihan presentasi (15 menit demo + 10 menit tanya-jawab)

## Pembagian tugas

| Anggota | Modul | Fitur |
|---|---|---|
| A (Elisabeth) | Pengguna, pelanggan, penerimaan unit | F02, F03, F04, F05 |
| B | Tiket, status, teknisi, stok | F06, F07, F08 |
| C | Biaya, nota, halaman publik, API | F09, F10, REST API |

(Sesuaikan nama anggota dan jumlah orang dengan kelompokmu.)

## Akun uji (dari seeder)

Password akun admin: `admin1`. Password teknisi1, teknisi2, pemilik: `password`. Ganti ke password yang lebih kuat sebelum deploy publik, dan tulis di README sebagai akun uji.

| Role | Username |
|---|---|
| Admin | admin (password: admin1) |
| Teknisi | teknisi1, teknisi2 |
| Pemilik | pemilik |

## Keputusan kelompok soal pembagian tugas

Keputusan sementara: Elisabeth mengerjakan seluruh kode, pembagian dilakukan saat penjelasan/presentasi.

Risiko yang perlu diingat (dari ketentuan tugas):
- Tiap anggota wajib punya minimal 15 commit bermakna, dinilai dari riwayat commit di GitHub. Anggota tanpa commit nilainya bisa turun, dan aspek "commit merata antaranggota" juga terpengaruh.
- Saat tanya-jawab, setiap anggota harus bisa menjelaskan kodenya. Anggota yang tidak pernah membaca atau menjalankan kode berisiko mendapat nilai 0 untuk bagian itu.

Tugas aman untuk teman (tidak merusak kode, tetap menghasilkan commit dan pemahaman):
- Menjalankan aplikasi di laptop sendiri (clone, composer install, migrate:fresh --seed) lalu menguji semua fitur dan mengisi tabel black-box
- Membuat gambar ERD (kode Mermaid sudah ada) dan use case diagram, lalu commit ke folder docs
- Menulis README (instalasi, akun uji, pembagian tugas, catatan penggunaan AI)
- Menyusun laporan (analisis, desain antarmuka, tabel pengujian) dan mengambil screenshot
- Menguji REST API di Postman dan menyimpan koleksinya ke repo
- Merekam video demo
- Mempelajari satu modul lalu menyiapkan penjelasan modul itu

## Ketentuan video (pesan dosen, 14 Des 2026)

- Dikumpulkan sebelum UAS mata kuliah Pemrograman Web (tanggal pasti: tanyakan ke dosen).
- Isi video: 3 orang bergantian menjelaskan (1) proses bisnis proyek, (2) database, (3) backend atau coding.
- Wajah penjelas harus tampak di video.
- Diunggah ke YouTube, link dikumpulkan paling lambat sebelum UAS.
- Perlu ditanyakan ke dosen: apakah ketentuan lain di dokumen awal (15 commit per anggota, deployment, presentasi minggu 16) tetap berlaku, dan apakah video boleh unlisted.

## Rencana isi video (usulan pembicara, sesuaikan)

| Peran | Pembicara | Isi yang dijelaskan | Durasi |
|---|---|---|---|
| Proses bisnis | Teman C | Masalah TeknoFix, 4 aktor, alur status tiket, demo singkat dari terima unit sampai diambil, nota, cek status | 2-3 menit |
| Database | Teman B | ERD 7 tabel, relasi dan foreign key, migrasi, seeder, tunjukkan isi tabel di HeidiSQL | 2 menit |
| Backend | Elisabeth | Struktur MVC Laravel, route, controller, middleware role, validasi, keamanan (CSRF, XSS, prepared statement), transaksi stok, nomor tiket, REST API | 2-3 menit |

Persiapan tiap pembicara:
- [ ] Clone repo, jalankan aplikasi di laptop sendiri, coba semua fitur
- [ ] Baca bagian yang akan dijelaskan (proses bisnis: alur tiket; database: ERD dan migrasi; backend: controller dan middleware)
- [ ] Tulis naskah singkat dan latihan
- [ ] Rekam (kamera menyala), gabungkan, unggah ke YouTube, kumpulkan link

Urutan kerja: selesaikan fitur dan deploy dulu, bekukan fitur beberapa hari sebelum rekaman.

## Tugas teman (siap dibagikan)

Menambahkan collaborator: repo GitHub > Settings > Collaborators > Add people > ketik username > Add to repository. Teman harus menerima undangan (email atau https://github.com/elisabeth-sim/simaservis/invitations). Ulangi untuk dosen (butuh username GitHub dosen).

Persiapan tiap teman (di laptop sendiri):
1. Pasang Laragon, Git, VS Code. Atur identitas Git milik sendiri: `git config --global user.name "Nama"` dan `git config --global user.email "email-akun-github"`.
2. `cd C:\laragon\www`, `git clone https://github.com/elisabeth-sim/simaservis.git`, `cd simaservis`, `composer install`, `copy .env.example .env`, `php artisan key:generate`.
3. Buat database kosong `simaservis` di HeidiSQL, isi bagian DB_ di `.env` (mysql, 127.0.0.1, 3306, simaservis, root, password kosong).
4. `php artisan storage:link` lalu `php artisan migrate:fresh --seed`, jalankan `php artisan serve`.
5. Alur kerja: `git pull`, kerjakan, `git add .`, `git commit -m "pesan sesuai isi"`, `git push`. Tiap orang mengerjakan file berbeda supaya tidak bentrok. Jangan commit file `.env`. Jangan mengubah isi folder `app/` tanpa memberi tahu Elisabeth; temuan bug dicatat di `docs/temuan-bug.md`.

Teman B (database): docs/erd.png, docs/database.md (penjelasan tiap tabel dan relasi), kamus data, ekspor file SQL (struktur + data contoh) ke docs/simaservis.sql, bagian README instalasi, uji black-box modul pelanggan, pengguna, suku cadang. Pembicara video: database.
Teman C (proses bisnis): docs/usecase.png, docs/proses-bisnis.md (aktor, alur status tiket), screenshot antarmuka ke docs/screenshot, koleksi Postman ke docs/postman_collection.json, bagian README akun uji dan cara pakai, uji black-box modul tiket, status, pembayaran, API. Pembicara video: proses bisnis.
Bersama: laporan (maks. 25 halaman), temuan bug di docs/temuan-bug.md, latihan penjelasan video.
Opsi tugas kode kecil (dipandu): ekspor Excel dan ekspor PDF untuk F12 laporan, seeder 1.000 tiket untuk uji performa.

## Pelacak commit (minimal 15 per anggota)

| Anggota | Jumlah commit | Target |
|---|---|---|
| A (Elisabeth) | 9 | 15 |
| B | 0 | 15 |
| C | 0 | 15 |

(Perbarui angka ini dengan `git log --oneline` atau lihat tab Commits di GitHub.)

Aturan commit: tiap anggota mengerjakan modulnya sendiri dan commit dari laptop/akun Git-nya sendiri, minimal 15 commit bermakna per orang. Cek jumlah commit per orang dengan `git shortlog -sn` atau GitHub > Insights > Contributors. Commit kecil dan sering, satu commit per langkah selesai, dengan pesan yang sesuai isinya.

## Hasil uji black-box (bahan laporan)

Tambahkan baris baru tiap selesai menguji fitur.

| No | Fitur | Skenario | Hasil diharapkan | Status |
|---|---|---|---|---|
| 1 | Login | Username dan password admin benar | Masuk ke dashboard | Lulus |
| 2 | Login | Password salah | Muncul pesan error merah | Lulus |
| 3 | Autorisasi | Buka /dashboard tanpa login | Dialihkan ke halaman login | Lulus |
| 4 | Role | Admin membuka halaman khusus teknisi | Ditolak (403) | Lulus |
| 5 | Role | Teknisi membuka halaman khusus admin | Ditolak (403) | Lulus |
| 6 | Logout | Klik tombol Keluar | Kembali ke halaman login | Lulus |
| 7 | Pelanggan | Lihat daftar pelanggan | Tabel tampil, pencarian dan urutan berfungsi | Lulus |
| 8 | Pelanggan | Tambah dengan data benar | Tersimpan dan muncul pesan sukses | Lulus |
| 9 | Pelanggan | No. HP tidak valid (123) | Ditolak dengan pesan error | Lulus |
| 10 | Pelanggan | Ubah data pelanggan | Data berubah | Lulus |
| 11 | Pelanggan | Hapus pelanggan tanpa tiket | Terhapus | Lulus |
| 12 | Pelanggan | Hapus pelanggan yang sudah punya tiket | Ditolak dengan pesan | Lulus |
| 13 | Role | Teknisi membuka halaman pelanggan | Ditolak (403) | Lulus |
| 14 | Keamanan | Nama berisi tag script | Tampil sebagai teks biasa (XSS aman) | Lulus |
| 15 | Terima unit | Isi data lengkap + foto JPG | Pindah ke detail, nomor tiket TFX-tanggal-urutan | Belum dites |
| 16 | Nomor tiket | Terima unit kedua di hari yang sama | Nomor urut naik 1 | Belum dites |
| 17 | Terima unit | Keluhan dikosongkan | Ditolak dengan pesan error | Belum dites |
| 18 | Upload foto | File bukan gambar (PDF) | Ditolak | Belum dites |
| 19 | Upload foto | Ukuran lebih dari 2 MB | Ditolak | Belum dites |
| 20 | Detail tiket | Buka tiket yang baru dibuat | Foto tampil, riwayat berisi status Diterima | Belum dites |
| 21 | Detail tiket | Buka tiket hasil seeder | Data, riwayat, dan suku cadang tampil | Belum dites |
| 22 | Role | Teknisi membuka /tiket/create | Ditolak (403) | Belum dites |
| 23 | Keamanan | Keluhan berisi tag script | Tampil sebagai teks biasa (XSS aman) | Belum dites |
| 24 | Penugasan | Admin menugaskan teknisi pada tiket | Teknisi tersimpan, riwayat mencatat penugasan | Belum dites |
| 25 | Status | Admin ubah status pada tiket tanpa teknisi | Ditolak dengan pesan | Belum dites |
| 26 | Status | Ubah ke status berikutnya | Status berubah, riwayat bertambah | Belum dites |
| 27 | Status | Lompat status lewat manipulasi form | Ditolak (urutan wajib) | Belum dites |
| 28 | Status | Menunggu persetujuan biaya tanpa catatan | Ditolak | Belum dites |
| 29 | Status | Dibatalkan tanpa alasan | Ditolak | Belum dites |
| 30 | Status | Tiket mencapai Selesai - siap diambil | Tanggal selesai terisi otomatis | Belum dites |
| 31 | Role | Teknisi melihat daftar tiket | Hanya tiket miliknya | Belum dites |
| 32 | Role | Teknisi membuka tiket milik teknisi lain | Ditolak (403) | Belum dites |
| 33 | Status | Tiket berstatus Selesai - siap diambil | Dropdown status tidak menyediakan Diambil (hanya lewat pembayaran) | Belum dites |
| 34 | Status | Tiket sudah Diambil atau Dibatalkan | Tidak ada form ubah status | Belum dites |
| 35 | Pengguna | Admin membuka menu Pengguna | Daftar akun tampil | Belum dites |
| 36 | Pengguna | Tambah teknisi baru dengan data benar | Tersimpan dan bisa login | Belum dites |
| 37 | Pengguna | Username sudah dipakai | Ditolak | Belum dites |
| 38 | Pengguna | Password kurang dari 8 karakter atau konfirmasi beda | Ditolak | Belum dites |
| 39 | Pengguna | Ubah data tanpa mengisi password | Password lama tetap berlaku | Belum dites |
| 40 | Pengguna | Nonaktifkan akun | Tidak bisa login, sesi yang sedang aktif langsung keluar | Belum dites |
| 41 | Pengguna | Admin menonaktifkan atau mengubah peran akunnya sendiri | Ditolak | Belum dites |
| 42 | Role | Teknisi membuka /pengguna | Ditolak (403) | Belum dites |
| 43 | Keamanan | Cek kolom password di database | Tersimpan sebagai hash, bukan teks asli | Belum dites |
| 44 | Suku cadang | Tambah suku cadang dengan data benar | Tersimpan dan tampil di daftar | Belum dites |
| 45 | Suku cadang | Kode yang sudah dipakai | Ditolak | Belum dites |
| 46 | Suku cadang | Stok atau harga bernilai negatif | Ditolak | Belum dites |
| 47 | Suku cadang | Stok sama dengan atau di bawah stok minimum | Ditandai menipis di daftar | Belum dites |
| 48 | Suku cadang | Hapus suku cadang yang sudah pernah dipakai tiket | Ditolak dengan pesan | Belum dites |
| 49 | Role | Teknisi membuka /suku-cadang | Ditolak (403) | Belum dites |
| 50 | Pemakaian part | Panel catat suku cadang pada tiket berstatus Dalam perbaikan | Panel tampil; pada status lain tidak tampil | Belum dites |
| 51 | Pemakaian part | Catat RAM-001 jumlah 2 | Stok RAM-001 berkurang 2, baris muncul dengan subtotal | Belum dites |
| 52 | Pemakaian part | Catat suku cadang yang sama lagi | Jumlah digabung dalam satu baris | Belum dites |
| 53 | Pemakaian part | Jumlah melebihi stok | Ditolak, stok tidak berubah | Belum dites |
| 54 | Pemakaian part | Hapus baris pemakaian | Stok kembali seperti semula | Belum dites |
| 55 | Role | Teknisi mencatat suku cadang pada tiket milik teknisi lain | Ditolak (403) | Belum dites |
| 56 | Database | Cek tabel pemakaian_part | harga_satuan tersimpan sesuai harga saat dipakai | Belum dites |
| 57 | Dashboard | Admin membuka dashboard | 4 kartu angka, 2 grafik, dan tabel stok menipis tampil | Belum dites |
| 58 | Dashboard | Terima unit baru lalu muat ulang dashboard | Unit masuk bulan ini bertambah 1 | Belum dites |
| 59 | Dashboard | Catat suku cadang sampai stok sama dengan atau di bawah minimum | Suku cadang muncul di tabel stok menipis | Belum dites |
| 60 | Role | Login pemilik | Dashboard tampil (hanya baca), tidak ada menu admin | Belum dites |
| 61 | Role | Login teknisi | Dashboard hanya berisi tiket miliknya, tanpa data pendapatan | Belum dites |
| 62 | Performa | Muat dashboard dengan data 1.000 tiket | Di bawah 3 detik | Belum dites |
| 63 | Biaya | Isi biaya jasa pada tiket berstatus Diagnosa | Tersimpan, riwayat mencatat perubahan biaya | Belum dites |
| 64 | Biaya | Minta persetujuan biaya saat biaya jasa masih 0 | Ditolak dengan pesan | Belum dites |
| 65 | Biaya | Catat suku cadang pada tiket | Total biaya (jasa + suku cadang) ikut bertambah | Belum dites |
| 66 | Pembayaran | Catat pembayaran Tunai pada tiket Selesai - siap diambil | Pembayaran tersimpan, status jadi Diambil, pindah ke nota | Belum dites |
| 67 | Pembayaran | Catat pembayaran kedua pada tiket yang sama | Ditolak (satu tiket satu pembayaran) | Belum dites |
| 68 | Nota | Buka dan cetak nota | Tampil rapi, tombol cetak tidak ikut tercetak, bisa disimpan sebagai PDF | Belum dites |
| 69 | Dashboard | Setelah pembayaran dicatat | Pendapatan bulan ini bertambah sebesar total | Belum dites |
| 70 | Role | Teknisi membuka halaman nota | Ditolak (403) | Belum dites |
| 71 | Biaya | Ubah biaya jasa pada tiket Diambil atau Dibatalkan | Ditolak | Belum dites |
| 72 | F10 | Buka halaman utama tanpa login | Form cek status tampil | Belum dites |
| 73 | F10 | Masukkan nomor tiket yang valid | Status, perangkat, tanggal, dan riwayat tampil | Belum dites |
| 74 | F10 | Nomor tiket tidak ada | Pesan nomor tiket tidak ditemukan | Belum dites |
| 75 | F10 | Nomor tiket huruf kecil atau ada spasi | Tetap ditemukan | Belum dites |
| 76 | F10 | Periksa data yang tampil | Tidak ada nama, no HP, atau biaya | Belum dites |
| 77 | API | POST /api/login dengan akun benar | 200 dan token dikembalikan | Lulus |
| 78 | API | POST /api/login dengan password salah | 401 | Belum dites |
| 79 | API | GET /api/tiket/{no_tiket} yang valid | 200 JSON data dan riwayat | Belum dites |
| 80 | API | GET /api/tiket/{no_tiket} yang tidak ada | 404 JSON | Belum dites |
| 81 | API | GET /api/suku-cadang | 200 daftar suku cadang dan stok | Belum dites |
| 82 | API | POST /api/tiket/{id}/status tanpa token | 401 | Belum dites |
| 83 | API | POST status dengan token teknisi pada tiketnya, status berikutnya | 200, status berubah, riwayat bertambah | Belum dites |
| 84 | API | POST status melompati urutan | 422 | Belum dites |
| 85 | API | POST status oleh teknisi pada tiket teknisi lain | 403 | Belum dites |
| 86 | Laporan | Admin membuka menu Laporan | Halaman tampil dengan periode bawaan bulan ini | Belum dites |
| 87 | Laporan | Ubah periode lalu klik Tampilkan | Ringkasan, tabel per hari, dan tabel per teknisi menyesuaikan | Belum dites |
| 88 | Laporan | Tanggal sampai lebih awal dari tanggal dari | Ditolak dengan pesan | Belum dites |
| 89 | Laporan | Klik Ekspor Excel | File .xlsx terunduh, dua sheet, angka sama dengan di layar | Belum dites |
| 90 | Laporan | Klik Cetak / PDF | Halaman cetak rapi dan bisa disimpan sebagai PDF | Belum dites |
| 91 | Laporan | Pendapatan bulan ini dibanding dashboard | Angkanya sama | Belum dites |
| 92 | Role | Pemilik membuka Laporan | Bisa melihat dan mengekspor | Belum dites |
| 93 | Role | Teknisi membuka /laporan | Ditolak (403) | Belum dites |

## ERD (kode Mermaid)

Cara pakai: paste di draw.io (Arrange > Insert > Advanced > Mermaid) atau di mermaid.live, lalu export PNG untuk laporan.

```
erDiagram
    users |o--o{ tiket_servis : "menangani"
    users ||--o{ riwayat_status : "mencatat"
    pelanggan ||--o{ tiket_servis : "memiliki"
    tiket_servis ||--o{ riwayat_status : "punya"
    tiket_servis ||--o{ pemakaian_part : "memakai"
    suku_cadang ||--o{ pemakaian_part : "dipakai di"
    tiket_servis ||--o| pembayaran : "dibayar lewat"

    users {
        bigint id PK
        string name
        string username UK
        string email
        string password
        enum role
        boolean aktif
    }
    pelanggan {
        bigint id PK
        string nama
        string no_hp
        string email
        text alamat
    }
    tiket_servis {
        bigint id PK
        string no_tiket UK
        bigint pelanggan_id FK
        bigint teknisi_id FK
        string jenis_perangkat
        string merek
        string no_seri
        text keluhan
        string kelengkapan
        string foto
        string status
        bigint biaya_jasa
        timestamp tgl_masuk
        timestamp tgl_selesai
    }
    riwayat_status {
        bigint id PK
        bigint tiket_id FK
        string status
        text catatan
        bigint user_id FK
        timestamp waktu
    }
    suku_cadang {
        bigint id PK
        string kode UK
        string nama
        string kategori
        int stok
        int stok_minimum
        bigint harga
    }
    pemakaian_part {
        bigint id PK
        bigint tiket_id FK
        bigint part_id FK
        int jumlah
        bigint harga_satuan
    }
    pembayaran {
        bigint id PK
        bigint tiket_id FK
        bigint total
        string metode
        timestamp tgl_bayar
    }
```

## Perintah uji API (Postman dan curl)

Server `php artisan serve` harus menyala. Semua permintaan memakai header `Accept: application/json`.

Cari id dan nomor tiket di HeidiSQL:
```
SELECT t.id, t.no_tiket, t.status, t.biaya_jasa, u.username AS teknisi
FROM tiket_servis t LEFT JOIN users u ON u.id = t.teknisi_id
ORDER BY t.id DESC;
```
Pilih satu tiket milik teknisi1 berstatus "Menunggu persetujuan biaya" (untuk uji sukses, status baru "Dalam perbaikan") dan satu tiket milik teknisi2 (untuk uji 403). Tiket berstatus Diterima belum punya teknisi, jadi tidak bisa dipakai uji token teknisi kecuali ditugaskan dulu lewat web.

curl di terminal Windows (Laragon):
```
curl -i -X POST http://127.0.0.1:8000/api/login -H "Accept: application/json" -H "Content-Type: application/json" -d "{\"username\":\"teknisi1\",\"password\":\"password\"}"
curl -i -X POST http://127.0.0.1:8000/api/login -H "Accept: application/json" -H "Content-Type: application/json" -d "{\"username\":\"teknisi1\",\"password\":\"salah\"}"
curl -i http://127.0.0.1:8000/api/tiket/NOMOR_TIKET -H "Accept: application/json"
curl -i http://127.0.0.1:8000/api/tiket/TFX-00000000-999 -H "Accept: application/json"
curl -i http://127.0.0.1:8000/api/suku-cadang -H "Accept: application/json"
curl -i -X POST http://127.0.0.1:8000/api/tiket/ID_TIKET/status -H "Accept: application/json" -H "Content-Type: application/json" -d "{\"status\":\"Dalam perbaikan\"}"
curl -i -X POST http://127.0.0.1:8000/api/tiket/ID_TIKET/status -H "Accept: application/json" -H "Content-Type: application/json" -H "Authorization: Bearer TOKEN" -d "{\"status\":\"Dalam perbaikan\"}"
```
Hasil yang diharapkan: 200, 401, 200, 404, 200, 401 (tanpa token), 200 (dengan token). Lalu status melompat atau tiket teknisi lain: 422 dan 403.

Di Postman: simpan token otomatis lewat tab Scripts (Post-response) pada permintaan login: `pm.collectionVariables.set("token", pm.response.json().token);` lalu pakai `{{token}}` di Authorization > Bearer Token.

## Rencana commit bermakna (target 15 per anggota)

Prinsip: satu commit = satu bagian pekerjaan yang benar-benar selesai, dengan pesan yang sesuai isi. Jangan dipecah buatan atau diisi pesan "update".

- [ ] Tambah manajemen pengguna dan peran (F02)
- [ ] Perbaiki bug hasil tes F02/F04/F06 (kalau ada)
- [ ] Tambah controller dan rute suku cadang (F07 tahap 1)
- [ ] Tambah tampilan CRUD suku cadang dan menu (F07 tahap 1)
- [ ] Tambah pemakaian suku cadang pada tiket, stok berkurang otomatis (F07 tahap 2)
- [ ] Tambah peringatan stok minimum di dashboard (F08)
- [ ] Tambah README awal dan catatan penggunaan AI
- [ ] Tambah gambar ERD ke dokumentasi
- [ ] Commit lain dari F09 sampai F12, REST API, dan perbaikan bug

## Catatan penggunaan AI (bahan README, wajib)

Aturan tugas: pemakaian AI generatif harus dicatat di README (bagian apa dan prompt utamanya). Setiap anggota harus paham kode yang dipakai.

| Bagian | Dibantu AI untuk | Prompt utama (ringkas) |
|---|---|---|
| Persiapan dan Git | Langkah instalasi Laragon, GitHub, push pertama | "kasih aku langkah2 pengerjaannya" |
| Database | Migrasi 7 tabel, model dan relasi, seeder | "buatkan migrasi 7 tabel SIMASERVIS" |
| Autentikasi | Login username, middleware role, layout Bootstrap | "lanjutkan login dan role" |
| F03, F04, F05, F06, F02 | Controller, view, validasi, nomor tiket, alur status | "lanjut F03", "lanjut F06", "lanjut F02" |
| ERD | Kode Mermaid untuk gambar ERD | "kalo ERD kek mana" |

Tambahkan baris baru tiap memakai AI untuk bagian lain. Pastikan kamu bisa menjelaskan sendiri cara kerja tiap bagian itu saat tanya-jawab.

## Catatan masalah dan solusi

- Lupa tanda hubung di `composer create-project`: yang benar `create-project`.
- Identitas Git harus diatur dulu sebelum commit (`git config --global user.name` dan `user.email`).
- Jangan pakai XAMPP bersamaan dengan Laragon (port 80, 443, 3306 bentrok). Pakai Laragon saja. `localhost/phpmyadmin` Forbidden itu normal, pakai HeidiSQL.
- `.env` bawaan Laravel memakai sqlite. Ganti ke `DB_CONNECTION=mysql` dan hapus tanda `#` di baris DB lainnya.
- Error "Table 'pelanggan' already exists" saat migrate: file migrasi punya dua `Schema::create` untuk tabel yang sama. Sisakan satu.
- Di `php artisan tinker`, hanya ketik kode PHP. Perintah git harus diketik setelah `exit`.
- Nama class model ditulis persis huruf besar (`Pelanggan`, bukan `pelanggan`). Di Windows tetap jalan, tapi di hosting Linux akan error.
- Pesan commit harus bermakna (dinilai dari riwayat commit). Contoh bagus: "Tambah seeder data contoh", bukan mengulang pesan lama.
- Error "Undefined property ApplicationBuilder::$withMiddleware" di `bootstrap/app.php`: baris `->withMiddleware(...)` tertulis salah (dobel atau tanpa kurung). Solusi: ganti seluruh isi `bootstrap/app.php` dengan versi standar yang berisi alias middleware `role`.
- Jangan copy-paste tulisan prompt terminal (misalnya `C:\laragon\www\simaservis(main -> origin)`) ke terminal. Tanda `->` dibaca `>` (simpan ke file) sehingga terbentuk file kosong bernama `origin)`. Kalau terlanjur ter-commit: `git rm "origin)"`, commit, push. Salin hanya perintah setelah tanda `λ`.
- Jalankan perintah git hanya di folder `C:\laragon\www\simaservis` (bukan `C:\laragon\www`). Jangan jalankan `git config --global --add safe.directory` untuk folder `www`.
- Error "SQLSTATE[HY000] [1049] Unknown database 'simaservis'" (muncul di semua halaman karena SESSION_DRIVER=database): database tidak ada di server MySQL yang sedang menyala. Penyebab umum: XAMPP/MySQL lain aktif di port 3306, atau MySQL Laragon belum menyala. Solusi: tutup XAMPP, Mulai Semua di Laragon, cek HeidiSQL. Kalau database memang tidak ada: `CREATE DATABASE simaservis CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;` lalu `php artisan migrate:fresh --seed`.
- Di VS Code, huruf "U" hijau di samping file = file baru belum masuk Git (Untracked), "M" = file diubah. Angka merah (misalnya "8") = jumlah peringatan editor. Di file Blade biasanya palsu karena VS Code tidak mengerti sintaks Blade di dalam tag HTML. Yang jadi patokan: halaman di browser jalan atau tidak.
- Halaman form tampil polos (tanpa navbar dan tanpa gaya Bootstrap) dan tombol Simpan tidak menyimpan apa-apa: file `create.blade.php` atau `edit.blade.php` salah isi (berisi kode `_form` langsung, tidak ada `@extends('layouts.app')` dan tidak ada tag `<form>`). Perbaiki dengan mengisi `create` dan `edit` memakai pembungkus yang benar, sedangkan isi kolom-kolom hanya di `_form.blade.php`.
- Kolom angka (stok, harga) diisi tanpa titik pemisah ribuan: ketik `250000`, bukan `250.000`.
- Garis merah di VS Code pada `$berikutnya` di model `TiketServis`: blok pengganti ditempel di tempat yang salah (di awal fungsi `statusTujuan`, sebelum variabelnya dibuat) sehingga variabel belum ada, sementara blok lama masih tersisa. Solusi: ganti seluruh isi file `TiketServis.php` dengan versi lengkap. Waktu mengganti potongan kode, pastikan blok lama dihapus dan blok baru berada di posisi yang sama.
- Error "Target class [App\Http\Controllers\DashboardController] does not exist": rute /dashboard sudah memanggil DashboardController tetapi file controller-nya belum dibuat. Solusi: `php artisan make:controller DashboardController` lalu isi dengan kode dashboard, atau sementara kembalikan rute ke `fn () => view('dashboard')`. Rute baru jangan dipasang sebelum file yang dipanggilnya ada.
- Menambah collaborator: repo di GitHub, Settings, Collaborators, Add people, ketik username, pilih, Add to repository. Orang yang diundang harus menerima undangan lewat email atau di github.com/elisabeth-sim/simaservis/invitations. Setelah itu mereka clone repo dan mengatur git config user.name dan user.email sendiri (email sama dengan akun GitHub-nya) supaya commit tercatat atas nama mereka.
- HeidiSQL menampilkan hasil kosong (0 baris) untuk tiket_servis padahal aplikasi punya data: cek tulisan versi di pojok kiri bawah HeidiSQL. "MySQL 8.4.3" = server Laragon, "MariaDB 10.4.32" = server XAMPP (daftar database lain seperti code.php, crud_pbo, phpmyadmin juga tanda XAMPP). Dua server tidak boleh berebut port 3306. Cara cek server yang dipakai Laravel: `php artisan tinker --execute="echo DB::selectOne('select version() as v')->v;"` dan `php artisan tinker --execute="echo App\Models\TiketServis::count();"`. Jalan pintas mencari id tiket tanpa SQL: login admin, menu Tiket Servis, arahkan mouse ke tombol Detail, id ada di akhir URL (/tiket/ID).
- Daftar tiket dan dropdown pelanggan kosong: database yang dipakai aplikasi kosong (sering karena server MySQL yang salah, lihat catatan XAMPP vs Laragon). Isi ulang dengan `php artisan migrate:fresh --seed` (hapus semua data lalu isi 4 akun, 15 pelanggan, 20 suku cadang, 30 tiket). Cek: `php artisan tinker --execute="echo App\\Models\\TiketServis::count();"` harus 30.
- TiketSeeder versi baru bisa dijalankan ulang tanpa menghapus data dan jumlahnya bisa diatur: `php artisan db:seed --class=TiketSeeder` (default 30), atau di terminal Windows `set SEED_TIKET=1000 && php artisan db:seed --class=TiketSeeder` untuk uji performa 1.000 tiket (skenario 62).
- Seeder 1.000 tiket berhasil dijalankan (7 detik) dan di-push. Total tiket sekarang sekitar 1.030. Langkah uji performa: buka dashboard dan daftar tiket, tekan F12 di browser, tab Network, muat ulang, lihat waktu Load (target di bawah 3 detik). Jika daftar tiket lambat, ubah ke server-side DataTables atau paginasi.
- Pembagian commit teman: bagian akhir pengerjaan (README, dokumentasi, uji, laporan, video) boleh diberikan ke teman, asalkan benar-benar mereka yang mengerjakan dan paham isinya, karena riwayat commit dan pemahaman dinilai.
