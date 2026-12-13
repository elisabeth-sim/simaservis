@extends('layouts.app')

@section('judul', 'Ubah Pengguna - SIMASERVIS')

@section('isi')
    <h4 class="mb-3">Ubah Pengguna</h4>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('pengguna.update', $pengguna) }}" method="POST">
                @csrf
                @method('PUT')
                @include('pengguna._form')
            </form>
        </div>
    </div>
@endsection