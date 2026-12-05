@extends('layouts.app')

@section('judul', 'Tambah Pelanggan - SIMASERVIS')

@section('isi')
    <h4 class="mb-3">Tambah Pelanggan</h4>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('pelanggan.store') }}" method="POST">
                @csrf
                @include('pelanggan._form')
            </form>
        </div>
    </div>
@endsection