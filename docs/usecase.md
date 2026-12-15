# Use Case SIMASERVIS

```mermaid
flowchart LR
  A([Admin])
  T([Teknisi])
  P([Pemilik])
  C([Pelanggan])
  subgraph SIMASERVIS
    U1(Login / logout)
    U2(Kelola pengguna)
    U3(Kelola pelanggan)
    U4(Terima unit dan buat tiket)
    U5(Tugaskan teknisi)
    U6(Ubah status tiket)
    U7(Kelola suku cadang)
    U8(Catat pemakaian suku cadang)
    U9(Catat pembayaran dan cetak nota)
    U10(Lihat dashboard)
    U11(Lihat dan ekspor laporan)
    U12(Cek status servis)
  end
  A --- U1 & U2 & U3 & U4 & U5 & U6 & U7 & U8 & U9 & U10 & U11
  T --- U1 & U6 & U8 & U10
  P --- U1 & U10 & U11
  C --- U12
```
