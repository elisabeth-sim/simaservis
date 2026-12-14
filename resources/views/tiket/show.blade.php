@extends('layouts.app')

@section('judul', 'Tiket ' . $tiket->no_tiket . ' - SIMASERVIS')

@section('isi')
    @php
        $totalPart = $tiket->pemakaian->sum(fn ($pm) => $pm->jumlah * $pm->harga_satuan);
    @endphp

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

            @if ($tiket->pemakaian->isNotEmpty() || $bolehCatatPart)
                <div class="card shadow-sm">
                    <div class="card-header">Suku cadang dipakai</div>

                    @if ($tiket->pemakaian->isNotEmpty())
                        <div class="table-responsive">
                            <table class="table table-sm mb-0">
                                <thead>
                                    <tr>
                                        <th>Suku cadang</th>
                                        <th>Jumlah</th>
                                        <th>Harga satuan</th>
                                        <th>Subtotal</th>
                                        @if ($bolehCatatPart)
                                            <th></th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($tiket->pemakaian as $pm)
                                        <tr>
                                            <td>{{ $pm->part->nama }}</td>
                                            <td>{{ $pm->jumlah }}</td>
                                            <td>Rp {{ number_format($pm->harga_satuan, 0, ',', '.') }}</td>
                                            <td>Rp {{ number_format($pm->jumlah * $pm->harga_satuan, 0, ',', '.') }}</td>
                                            @if ($bolehCatatPart)
                                                <td class="text-end">
                                                    <form action="{{ route('tiket.part.destroy', [$tiket, $pm]) }}" method="POST"
                                                          onsubmit="return confirm('Hapus pemakaian ini? Stok akan dikembalikan.')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                                    </form>
                                                </td>
                                            @endif
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="3" class="text-end">Total suku cadang</th>
                                        <th>Rp {{ number_format($totalPart, 0, ',', '.') }}</th>
                                        @if ($bolehCatatPart)
                                            <th></th>
                                        @endif
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    @else
                        <div class="card-body text-muted">Belum ada suku cadang yang dicatat.</div>
                    @endif

                    @if ($bolehCatatPart)
                        <div class="card-body border-top">
                            <form action="{{ route('tiket.part.store', $tiket) }}" method="POST" class="row g-2">
                                @csrf
                                <div class="col-md-7">
                                    <select name="part_id" class="form-select @error('part_id') is-invalid @enderror" required>
                                        <option value="">-- Pilih suku cadang --</option>
                                        @foreach ($daftarPart as $dp)
                                            <option value="{{ $dp->id }}" @selected(old('part_id') == $dp->id)>
                                                {{ $dp->nama }} (stok {{ $dp->stok }}) - Rp {{ number_format($dp->harga, 0, ',', '.') }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('part_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-3">
                                    <input type="number" name="jumlah" min="1" max="100" value="{{ old('jumlah', 1) }}"
                                           class="form-control @error('jumlah') is-invalid @enderror" required>
                                    @error('jumlah')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-2 d-grid">
                                    <button type="submit" class="btn btn-primary">Catat</button>
                                </div>
                            </form>
                        </div>
                    @endif
                </div>
            @endif
        </div>

        <div class="col-lg-4">
            @if (auth()->user()->role === 'admin' && ! in_array($tiket->status, ['Diambil', 'Dibatalkan']))
                            @php
                $bolehBiaya = in_array($tiket->status, ['Diagnosa', 'Menunggu persetujuan biaya', 'Dalam perbaikan', 'Selesai - siap diambil'], true);
                $pembayaran = $tiket->pembayaran;
            @endphp

            <div class="card shadow-sm mb-3">
                <div class="card-header">Rincian biaya</div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Biaya jasa</span>
                        <span>Rp {{ number_format($tiket->biaya_jasa, 0, ',', '.') }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Suku cadang</span>
                        <span>Rp {{ number_format($tiket->total_part, 0, ',', '.') }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between fw-bold">
                        <span>Total</span>
                        <span>Rp {{ number_format($tiket->total_biaya, 0, ',', '.') }}</span>
                    </li>
                </ul>

                @if ($bolehBiaya)
                    <div class="card-body border-top">
                        <form action="{{ route('tiket.biaya', $tiket) }}" method="POST">
                            @csrf
                            <label for="biaya_jasa" class="form-label">Biaya jasa (Rp)</label>
                            <div class="input-group">
                                <input type="number" name="biaya_jasa" id="biaya_jasa" min="0" max="10000000"
                                       value="{{ old('biaya_jasa', $tiket->biaya_jasa) }}"
                                       class="form-control @error('biaya_jasa') is-invalid @enderror" required>
                                <button type="submit" class="btn btn-outline-primary">Simpan</button>
                                @error('biaya_jasa')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-text">Isi angka tanpa titik, misalnya 150000.</div>
                        </form>
                    </div>
                @endif
            </div>

            @if (auth()->user()->role === 'admin')
                @if ($pembayaran)
                    <div class="alert alert-success">
                        <strong>Lunas</strong> via {{ $pembayaran->metode }}<br>
                        {{ $pembayaran->tgl_bayar->format('d/m/Y H:i') }}
                    </div>
                @elseif ($tiket->status === 'Selesai - siap diambil')
                    <div class="card shadow-sm mb-3">
                        <div class="card-header">Pembayaran dan serah terima</div>
                        <div class="card-body">
                            <form action="{{ route('tiket.bayar', $tiket) }}" method="POST"
                                  onsubmit="return confirm('Catat pembayaran dan serahkan unit?')">
                                @csrf
                                <label for="metode" class="form-label">Metode pembayaran</label>
                                <select name="metode" id="metode" class="form-select mb-2 @error('metode') is-invalid @enderror" required>
                                    <option value="Tunai">Tunai</option>
                                    <option value="Transfer">Transfer</option>
                                    <option value="QRIS">QRIS</option>
                                </select>
                                @error('metode')
                                    <div class="invalid-feedback d-block mb-2">{{ $message }}</div>
                                @enderror
                                <button type="submit" class="btn btn-success btn-sm">
                                    Catat pembayaran dan serahkan unit
                                </button>
                            </form>
                        </div>
                    </div>
                @endif

                <a href="{{ route('tiket.nota', $tiket) }}" target="_blank" class="btn btn-outline-secondary w-100 mb-3">
                    Cetak nota
                </a>
            @endif
            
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