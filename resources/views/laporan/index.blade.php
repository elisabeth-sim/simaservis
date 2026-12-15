@extends('layouts.app')

@section('judul', 'Laporan - SIMASERVIS')

@section('isi')
    @php
        $query = ['dari' => $dari->format('Y-m-d'), 'sampai' => $sampai->format('Y-m-d')];
    @endphp

    <h4 class="mb-3">Laporan</h4>

    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <form action="{{ route('laporan.index') }}" method="GET" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label for="dari" class="form-label">Dari tanggal</label>
                    <input type="date" name="dari" id="dari" value="{{ $dari->format('Y-m-d') }}"
                           class="form-control @error('dari') is-invalid @enderror" required>
                    @error('dari')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-3">
                    <label for="sampai" class="form-label">Sampai tanggal</label>
                    <input type="date" name="sampai" id="sampai" value="{{ $sampai->format('Y-m-d') }}"
                           class="form-control @error('sampai') is-invalid @enderror" required>
                    @error('sampai')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-primary">Tampilkan</button>
                    <a href="{{ route('laporan.excel', $query) }}" class="btn btn-success">Ekspor Excel</a>
                    <a href="{{ route('laporan.cetak', $query) }}" target="_blank" class="btn btn-outline-secondary">
                        Cetak / PDF
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Total pendapatan</div>
                    <div class="fs-4 fw-bold">Rp {{ number_format($ringkasan['pendapatan'], 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Jumlah transaksi</div>
                    <div class="fs-4 fw-bold">{{ $ringkasan['transaksi'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Unit masuk</div>
                    <div class="fs-4 fw-bold">{{ $ringkasan['unit_masuk'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Unit selesai</div>
                    <div class="fs-4 fw-bold">{{ $ringkasan['unit_selesai'] }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-header">Pendapatan per hari</div>
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th class="text-end">Transaksi</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($perHari as $h)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($h->tanggal)->format('d/m/Y') }}</td>
                                    <td class="text-end">{{ $h->transaksi }}</td>
                                    <td class="text-end">Rp {{ number_format($h->total, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted">Tidak ada pembayaran pada periode ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-header">Kinerja teknisi</div>
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead>
                            <tr>
                                <th>Teknisi</th>
                                <th class="text-end">Tiket masuk</th>
                                <th class="text-end">Selesai</th>
                                <th class="text-end">Pendapatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($perTeknisi as $t)
                                <tr>
                                    <td>{{ $t['nama'] }}</td>
                                    <td class="text-end">{{ $t['masuk'] }}</td>
                                    <td class="text-end">{{ $t['selesai'] }}</td>
                                    <td class="text-end">Rp {{ number_format($t['pendapatan'], 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">Belum ada teknisi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection