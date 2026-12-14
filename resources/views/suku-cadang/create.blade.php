@extends('layouts.app')

@section('judul', 'Tambah Suku Cadang - SIMASERVIS')

@section('isi')
    <h4 class="mb-3">Tambah Suku Cadang</h4>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('suku-cadang.store') }}" method="POST">
                @csrf
                @include('suku-cadang._form')
            </form>
        </div>
    </div>
@endsection