@extends('layouts.app')

@section('judul', 'Tiket ' . $tiket->no_tiket . ' - SIMASERVIS')

@section('isi')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">
            {{ $tiket->no_tiket }}
            <span class="badge text-bg-{{ $tiket->warna_status }}">{{ $tiket->status }}</span>
        </h4>
        <a href="{{ route('tiket.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
    </div>

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card shadow-sm mb-3">
                <div class="card-header">Data unit</div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Pelanggan</dt>
                        <dd class="col-sm-8">{{ $tiket->pelanggan->nama }} ({{ $tiket->pelanggan->no_hp }})</dd>

                        <dt class="col-sm-4">Perangkat</dt>
                        <dd class="col-sm-8">{{ $tiket->jenis_perangkat }} {{ $tiket->merek }}</dd>

                        <dt class="col-sm-4">Nomor seri</dt>
                        <dd class="col-sm-8">{{ $tiket->no_seri ?? '-' }}</dd>

                        <dt class="col-sm-4">Keluhan</dt>
                        <dd class="col-sm-8">{{ $tiket->keluhan }}</dd>

                        <dt class="col-sm-4">Kelengkapan</dt>
                        <dd class="col-sm-8">{{ $tiket->kelengkapan ?? '-' }}</dd>

                        <dt class="col-sm-4">Teknisi</dt>
                        <dd class="col-sm-8">{{ $tiket->teknisi->name ?? 'Belum ditugaskan' }}</dd>

                        <dt class="col-sm-4">Tanggal masuk</dt>
                        <dd class="col-sm-8">{{ $tiket->tgl_masuk->format('d/m/Y H:i') }}</dd>

                        <dt class="col-sm-4">Tanggal selesai</dt>
                        <dd class="col-sm-8">{{ $tiket->tgl_selesai?->format('d/m/Y H:i') ?? '-' }}</dd>

                        <dt class="col-sm-4">Biaya jasa</dt>
                        <dd class="col-sm-8">Rp {{ number_format($tiket->biaya_jasa, 0, ',', '.') }}</dd>
                    </dl>
                </div>
            </div>

            <div class="card shadow-sm mb-3">
                <div class="card-header">Riwayat status</div>
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead>
                            <tr>
                                <th>Waktu</th>
                                <th>Status</th>
                                <th>Catatan</th>
                                <th>Oleh</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($tiket->riwayat as $r)
                                <tr>
                                    <td class="text-nowrap">{{ $r->waktu->format('d/m/Y H:i') }}</td>
                                    <td>{{ $r->status }}</td>
                                    <td>{{ $r->catatan ?? '-' }}</td>
                                    <td>{{ $r->user->name }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($tiket->pemakaian->isNotEmpty())
                <div class="card shadow-sm">
                    <div class="card-header">Suku cadang dipakai</div>
                    <div class="table-responsive">
                        <table class="table table-sm mb-0">
                            <thead>
                                <tr>
                                    <th>Suku cadang</th>
                                    <th>Jumlah</th>
                                    <th>Harga satuan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($tiket->pemakaian as $pm)
                                    <tr>
                                        <td>{{ $pm->part->nama }}</td>
                                        <td>{{ $pm->jumlah }}</td>
                                        <td>Rp {{ number_format($pm->harga_satuan, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-header">Foto unit</div>
                <div class="card-body text-center">
                    @if ($tiket->foto)
                        <img src="{{ asset('storage/' . $tiket->foto) }}" alt="Foto unit"
                             class="img-fluid rounded">
                    @else
                        <span class="text-muted">Tidak ada foto</span>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection