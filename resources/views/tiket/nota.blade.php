<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nota {{ $tiket->no_tiket }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; }
        .nota {
            max-width: 800px;
            margin: 24px auto;
            background: #fff;
            padding: 32px;
            border: 1px solid #dee2e6;
        }
        @media print {
            body { background: #fff; }
            .nota { border: 0; margin: 0; padding: 0; max-width: 100%; }
        }
    </style>
</head>
<body>
    <div class="nota">
        <div class="d-flex justify-content-between align-items-start mb-3">
            <div>
                <h4 class="mb-0">TeknoFix Medan</h4>
                <div class="text-muted small">Jasa servis laptop, PC, printer, dan perangkat jaringan</div>
            </div>
            <div class="text-end">
                <div class="fw-bold">NOTA SERVIS</div>
                <div>{{ $tiket->no_tiket }}</div>
            </div>
        </div>

        <hr>

        <div class="row mb-3">
            <div class="col-6">
                <div class="text-muted small">Pelanggan</div>
                <div class="fw-semibold">{{ $tiket->pelanggan->nama }}</div>
                <div>{{ $tiket->pelanggan->no_hp }}</div>
            </div>
            <div class="col-6 text-end">
                <div class="text-muted small">Tanggal masuk</div>
                <div>{{ $tiket->tgl_masuk->format('d/m/Y H:i') }}</div>
                <div class="text-muted small mt-2">Tanggal selesai</div>
                <div>{{ $tiket->tgl_selesai?->format('d/m/Y H:i') ?? '-' }}</div>
            </div>
        </div>

        <div class="mb-3">
            <div class="text-muted small">Perangkat</div>
            <div>{{ $tiket->jenis_perangkat }} {{ $tiket->merek }}
                @if ($tiket->no_seri) (SN: {{ $tiket->no_seri }}) @endif
            </div>
            <div class="text-muted small mt-2">Keluhan</div>
            <div>{{ $tiket->keluhan }}</div>
            <div class="text-muted small mt-2">Teknisi</div>
            <div>{{ $tiket->teknisi->name ?? '-' }}</div>
        </div>

        <table class="table table-sm">
            <thead>
                <tr>
                    <th>Rincian</th>
                    <th class="text-end">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Biaya jasa servis</td>
                    <td class="text-end">Rp {{ number_format($tiket->biaya_jasa, 0, ',', '.') }}</td>
                </tr>
                @foreach ($tiket->pemakaian as $pm)
                    <tr>
                        <td>
                            {{ $pm->part->nama }}
                            <span class="text-muted">({{ $pm->jumlah }} x Rp {{ number_format($pm->harga_satuan, 0, ',', '.') }})</span>
                        </td>
                        <td class="text-end">Rp {{ number_format($pm->jumlah * $pm->harga_satuan, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="fw-bold">
                    <td>Total</td>
                    <td class="text-end">Rp {{ number_format($tiket->total_biaya, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>

        <div class="mb-4">
            @if ($tiket->pembayaran)
                <span class="badge text-bg-success fs-6">LUNAS</span>
                via {{ $tiket->pembayaran->metode }},
                {{ $tiket->pembayaran->tgl_bayar->format('d/m/Y H:i') }}
            @else
                <span class="badge text-bg-warning fs-6">BELUM DIBAYAR</span>
            @endif
        </div>

        <div class="row text-center mt-5">
            <div class="col-6">
                <div class="mb-5">Pelanggan</div>
                <div>( {{ $tiket->pelanggan->nama }} )</div>
            </div>
            <div class="col-6">
                <div class="mb-5">Admin</div>
                <div>( ........................ )</div>
            </div>
        </div>

        <div class="text-center mt-4">
            <div id="qr" class="d-inline-block"></div>
            <div class="text-muted small">Pindai untuk cek status servis</div>
        </div>

        <p class="text-center text-muted small mt-4 mb-0">Terima kasih telah mempercayakan perangkat Anda kepada TeknoFix Medan.</p>

        <div class="d-print-none mt-4 d-flex gap-2">
            <button type="button" class="btn btn-primary" onclick="window.print()">Cetak / Simpan PDF</button>
            <a href="{{ route('tiket.show', $tiket) }}" class="btn btn-secondary">Kembali ke tiket</a>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
    <script>
        new QRCode(document.getElementById('qr'), {
            text: {{ \Illuminate\Support\Js::from(route('cek-status', ['no' => $tiket->no_tiket])) }},
            width: 110,
            height: 110
        });
    </script>
</body>
</html>