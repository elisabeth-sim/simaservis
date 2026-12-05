@extends('layouts.app')

@section('judul', 'Ubah Pelanggan - SIMASERVIS')

@section('isi')
    <h4 class="mb-3">Ubah Pelanggan</h4>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('pelanggan.update', $pelanggan) }}" method="POST">
                @csrf
                @method('PUT')
                @include('pelanggan._form')
            </form>
        </div>
    </div>
@endsection