<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan {{ $dari->format('d/m/Y') }} - {{ $sampai->format('d/m/Y') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; }
        .laporan {
            max-width: 900px;
            margin: 24px auto;
            background: #fff;
            padding: 32px;
            border: 1px solid #dee2e6;
        }
        @media print {
            body { background: #fff; }
            .laporan { border: 0; margin: 0; padding: 0; max-width: 100%; }
        }
    </style>
</head>
<body>
    <div class="laporan">
        <h4 class="mb-0">Laporan Servis - TeknoFix Medan</h4>
        <div class="text-muted mb-3">
            Periode: {{ $dari->format('d/m/Y') }} s.d. {{ $sampai->format('d/m/Y') }}
        </div>

        <table class="table table-sm table-bordered w-auto mb-4">
            <tbody>
                <tr><th>Total pendapatan</th><td>Rp {{ number_format($ringkasan['pendapatan'], 0, ',', '.') }}</td></tr>
                <tr><th>Jumlah transaksi</th><td>{{ $ringkasan['transaksi'] }}</td></tr>
                <tr><th>Unit masuk</th><td>{{ $ringkasan['unit_masuk'] }}</td></tr>
                <tr><th>Unit selesai</th><td>{{ $ringkasan['unit_selesai'] }}</td></tr>
            </tbody>
        </table>

        <h6>Pendapatan per hari</h6>
        <table class="table table-sm table-bordered mb-4">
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

        <h6>Kinerja teknisi</h6>
        <table class="table table-sm table-bordered">
            <thead>
                <tr>
                    <th>Teknisi</th>
                    <th class="text-end">Tiket masuk</th>
                    <th class="text-end">Selesai</th>
                    <th class="text-end">Pendapatan</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($perTeknisi as $t)
                    <tr>
                        <td>{{ $t['nama'] }}</td>
                        <td class="text-end">{{ $t['masuk'] }}</td>
                        <td class="text-end">{{ $t['selesai'] }}</td>
                        <td class="text-end">Rp {{ number_format($t['pendapatan'], 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <p class="text-muted small mb-0">Dicetak pada {{ now()->format('d/m/Y H:i') }}</p>

        <div class="d-print-none mt-4 d-flex gap-2">
            <button type="button" class="btn btn-primary" onclick="window.print()">Cetak / Simpan PDF</button>
            <button type="button" class="btn btn-secondary" onclick="window.close()">Tutup</button>
        </div>
    </div>
</body>
</html>