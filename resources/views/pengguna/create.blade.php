@extends('layouts.app')

@section('judul', 'Tambah Pengguna - SIMASERVIS')

@section('isi')
    <h4 class="mb-3">Tambah Pengguna</h4>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('pengguna.store') }}" method="POST">
                @csrf
                @include('pengguna._form')
            </form>
        </div>
    </div>
@endsection