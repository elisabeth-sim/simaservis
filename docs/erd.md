# ERD SIMASERVIS

```mermaid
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
