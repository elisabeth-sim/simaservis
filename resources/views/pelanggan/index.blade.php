@extends('layouts.app')

@section('judul', 'Pelanggan - SIMASERVIS')

@push('styles')
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
@endpush

@section('isi')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Data Pelanggan</h4>
        <a href="{{ route('pelanggan.create') }}" class="btn btn-primary">+ Tambah Pelanggan</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body table-responsive">
            <table id="tabel-pelanggan" class="table table-striped table-hover w-100">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>No. HP</th>
                        <th>Email</th>
                        <th>Alamat</th>
                        <th>Tiket</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pelanggan as $p)
                        <tr>
                            <td>{{ $p->nama }}</td>
                            <td>{{ $p->no_hp }}</td>
                            <td>{{ $p->email ?? '-' }}</td>
                            <td>{{ $p->alamat ?? '-' }}</td>
                            <td>{{ $p->tiket_count }}</td>
                            <td class="text-nowrap">
                                <a href="{{ route('pelanggan.edit', $p) }}" class="btn btn-sm btn-warning">Ubah</a>
                                <form action="{{ route('pelanggan.destroy', $p) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus pelanggan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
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
        $('#tabel-pelanggan').DataTable({
            columnDefs: [{ orderable: false, targets: 5 }],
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