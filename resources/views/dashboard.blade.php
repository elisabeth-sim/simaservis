@extends('layouts.app')

@section('judul', 'Dashboard - SIMASERVIS')

@section('isi')
    <h4 class="mb-1">Dashboard</h4>
    <p class="text-muted">Selamat datang, {{ auth()->user()->name }}.</p>

    @if ($mode === 'teknisi')
        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted small">Tiket aktif saya</div>
                        <div class="fs-3 fw-bold">{{ $statistik['aktif'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted small">Sedang diperbaiki</div>
                        <div class="fs-3 fw-bold">{{ $statistik['dalam_perbaikan'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted small">Selesai bulan ini</div>
                        <div class="fs-3 fw-bold">{{ $statistik['selesai_bulan_ini'] }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Tiket aktif terbaru</span>
                <a href="{{ route('tiket.index') }}" class="btn btn-sm btn-outline-primary">Lihat semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead>
                        <tr>
                            <th>No. Tiket</th>
                            <th>Pelanggan</th>
                            <th>Perangkat</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tiketTerbaru as $t)
                            <tr>
                                <td class="text-nowrap">{{ $t->no_tiket }}</td>
                                <td>{{ $t->pelanggan->nama }}</td>
                                <td>{{ $t->jenis_perangkat }} {{ $t->merek }}</td>
                                <td><span class="badge text-bg-{{ $t->warna_status }}">{{ $t->status }}</span></td>
                                <td><a href="{{ route('tiket.show', $t) }}" class="btn btn-sm btn-info">Detail</a></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">Belum ada tiket aktif.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted small">Unit masuk bulan ini</div>
                        <div class="fs-3 fw-bold">{{ $statistik['unit_masuk'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted small">Unit selesai bulan ini</div>
                        <div class="fs-3 fw-bold">{{ $statistik['unit_selesai'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted small">Pendapatan bulan ini</div>
                        <div class="fs-3 fw-bold">Rp {{ number_format($statistik['pendapatan'], 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted small">Tiket aktif</div>
                        <div class="fs-3 fw-bold">{{ $statistik['tiket_aktif'] }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-lg-8">
                <div class="card shadow-sm h-100">
                    <div class="card-header">Pendapatan 6 bulan terakhir</div>
                    <div class="card-body">
                        <canvas id="grafik-pendapatan" height="130"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header">Tiket per status</div>
                    <div class="card-body">
                        <canvas id="grafik-status" height="220"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>
                    Peringatan stok minimum
                    @if ($jumlahMenipis > 0)
                        <span class="badge text-bg-danger">{{ $jumlahMenipis }}</span>
                    @endif
                </span>
                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('suku-cadang.index') }}" class="btn btn-sm btn-outline-primary">Kelola stok</a>
                @endif
            </div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama</th>
                            <th>Stok</th>
                            <th>Stok minimum</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($stokMenipis as $s)
                            <tr>
                                <td class="text-nowrap">{{ $s->kode }}</td>
                                <td>{{ $s->nama }}</td>
                                <td><span class="badge text-bg-danger">{{ $s->stok }}</span></td>
                                <td>{{ $s->stok_minimum }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">Semua stok aman.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection

@if ($mode === 'manajemen')
    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
        <script>
            new Chart(document.getElementById('grafik-pendapatan'), {
                type: 'bar',
                data: {
                    labels: {{ \Illuminate\Support\Js::from($labelBulan) }},
                    datasets: [{
                        label: 'Pendapatan (Rp)',
                        data: {{ \Illuminate\Support\Js::from($dataPendapatan) }},
                        backgroundColor: '#0d6efd'
                    }]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { callback: (v) => 'Rp ' + v.toLocaleString('id-ID') }
                        }
                    }
                }
            });

            new Chart(document.getElementById('grafik-status'), {
                type: 'doughnut',
                data: {
                    labels: {{ \Illuminate\Support\Js::from($labelStatus) }},
                    datasets: [{
                        data: {{ \Illuminate\Support\Js::from($dataStatus) }},
                        backgroundColor: ['#6c757d', '#0dcaf0', '#ffc107', '#0d6efd', '#198754', '#212529', '#dc3545']
                    }]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { position: 'bottom' } }
                }
            });
        </script>
    @endpush
@endif