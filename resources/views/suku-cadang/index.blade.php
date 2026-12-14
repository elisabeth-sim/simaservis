@extends('layouts.app')

@section('judul', 'Suku Cadang - SIMASERVIS')

@push('styles')
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
@endpush

@section('isi')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Suku Cadang</h4>
        <a href="{{ route('suku-cadang.create') }}" class="btn btn-primary">+ Tambah Suku Cadang</a>
    </div>

    @if ($jumlahMenipis > 0)
        <div class="alert alert-warning">
            {{ $jumlahMenipis }} suku cadang stoknya menipis (sama dengan atau di bawah stok minimum).
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body table-responsive">
            <table id="tabel-suku-cadang" class="table table-striped table-hover w-100">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Stok Min.</th>
                        <th>Harga</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($sukuCadang as $s)
                        <tr>
                            <td class="text-nowrap">{{ $s->kode }}</td>
                            <td>{{ $s->nama }}</td>
                            <td>{{ $s->kategori }}</td>
                            <td data-order="{{ $s->stok }}">
                                @if ($s->stok <= $s->stok_minimum)
                                    <span class="badge text-bg-danger">{{ $s->stok }} (menipis)</span>
                                @else
                                    {{ $s->stok }}
                                @endif
                            </td>
                            <td>{{ $s->stok_minimum }}</td>
                            <td class="text-nowrap" data-order="{{ $s->harga }}">
                                Rp {{ number_format($s->harga, 0, ',', '.') }}
                            </td>
                            <td class="text-nowrap">
                                <a href="{{ route('suku-cadang.edit', $s) }}" class="btn btn-sm btn-warning">Ubah</a>
                                <form action="{{ route('suku-cadang.destroy', $s) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus suku cadang ini?')">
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
        $('#tabel-suku-cadang').DataTable({
            columnDefs: [{ orderable: false, targets: 6 }],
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