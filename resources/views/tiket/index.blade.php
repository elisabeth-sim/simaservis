@extends('layouts.app')

@section('judul', 'Tiket Servis - SIMASERVIS')

@push('styles')
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
@endpush

@section('isi')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">{{ auth()->user()->role === 'teknisi' ? 'Tiket Saya' : 'Tiket Servis' }}</h4>
        @if (auth()->user()->role === 'admin')
            <a href="{{ route('tiket.create') }}" class="btn btn-primary">+ Terima Unit</a>
        @endif
    </div>

    <div class="card shadow-sm">
        <div class="card-body table-responsive">
            <table id="tabel-tiket" class="table table-striped table-hover w-100">
                <thead>
                    <tr>
                        <th>No. Tiket</th>
                        <th>Tgl Masuk</th>
                        <th>Pelanggan</th>
                        <th>Perangkat</th>
                        <th>Keluhan</th>
                        <th>Teknisi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($tiket as $t)
                        <tr>
                            <td class="text-nowrap">{{ $t->no_tiket }}</td>
                            <td class="text-nowrap" data-order="{{ $t->tgl_masuk->timestamp }}">
                                {{ $t->tgl_masuk->format('d/m/Y H:i') }}
                            </td>
                            <td>{{ $t->pelanggan->nama }}</td>
                            <td>{{ $t->jenis_perangkat }} {{ $t->merek }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($t->keluhan, 40) }}</td>
                            <td>{{ $t->teknisi->name ?? '-' }}</td>
                            <td>
                                <span class="badge text-bg-{{ $t->warna_status }}">{{ $t->status }}</span>
                            </td>
                            <td>
                                <a href="{{ route('tiket.show', $t) }}" class="btn btn-sm btn-info">Detail</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $('#tabel-tiket').DataTable({
            order: [[1, 'desc']],
            columnDefs: [{ orderable: false, targets: 7 }],
            language: {
                search: 'Cari:',
                lengthMenu: 'Tampilkan _MENU_ data',
                info: 'Menampilkan _START_-_END_ dari _TOTAL_ data',
                infoEmpty: 'Tidak ada data',
                zeroRecords: 'Data tidak ditemukan',
                paginate: { previous: 'Sebelumnya', next: 'Berikutnya' }
            }
        });
    </script>
@endpush