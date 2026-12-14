@extends('layouts.app')

@section('judul', 'Ubah Suku Cadang - SIMASERVIS')

@section('isi')
    <h4 class="mb-3">Ubah Suku Cadang</h4>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('suku-cadang.update', $sukuCadang) }}" method="POST">
                @csrf
                @method('PUT')
                @include('suku-cadang._form')
            </form>
        </div>
    </div>
@endsection