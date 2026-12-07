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
            @if (auth()->user()->role === 'admin' && ! in_array($tiket->status, ['Diambil', 'Dibatalkan']))
                <div class="card shadow-sm mb-3">
                    <div class="card-header">Penugasan teknisi</div>
                    <div class="card-body">
                        <form action="{{ route('tiket.tugaskan', $tiket) }}" method="POST">
                            @csrf
                            <select name="teknisi_id" class="form-select mb-2 @error('teknisi_id') is-invalid @enderror" required>
                                <option value="">-- Pilih teknisi --</option>
                                @foreach ($daftarTeknisi as $tk)
                                    <option value="{{ $tk->id }}" @selected(old('teknisi_id', $tiket->teknisi_id) == $tk->id)>
                                        {{ $tk->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('teknisi_id')
                                <div class="invalid-feedback d-block mb-2">{{ $message }}</div>
                            @enderror
                            <button type="submit" class="btn btn-primary btn-sm">Tugaskan</button>
                        </form>
                    </div>
                </div>
            @endif

            @if (count($statusTujuan) > 0)
                <div class="card shadow-sm mb-3">
                    <div class="card-header">Ubah status</div>
                    <div class="card-body">
                        <form action="{{ route('tiket.status', $tiket) }}" method="POST">
                            @csrf

                            <label for="status" class="form-label">Status baru</label>
                            <select name="status" id="status" class="form-select mb-2 @error('status') is-invalid @enderror" required>
                                @foreach ($statusTujuan as $s)
                                    <option value="{{ $s }}" @selected(old('status') == $s)>{{ $s }}</option>
                                @endforeach
                            </select>
                            @error('status')
                                <div class="invalid-feedback d-block mb-2">{{ $message }}</div>
                            @enderror

                            <label for="catatan" class="form-label">Catatan / diagnosa</label>
                            <textarea name="catatan" id="catatan" rows="3" maxlength="500"
                                      class="form-control mb-2 @error('catatan') is-invalid @enderror">{{ old('catatan') }}</textarea>
                            @error('catatan')
                                <div class="invalid-feedback d-block mb-2">{{ $message }}</div>
                            @enderror

                            <button type="submit" class="btn btn-success btn-sm">Simpan status</button>
                            <div class="form-text">
                                Catatan wajib untuk "Menunggu persetujuan biaya" dan "Dibatalkan".
                            </div>
                        </form>
                    </div>
                </div>
            @elseif (in_array($tiket->status, ['Diambil', 'Dibatalkan']))
                <div class="alert alert-secondary">Tiket ini sudah ditutup.</div>
            @endif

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