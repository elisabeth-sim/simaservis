@extends('layouts.app')

@section('judul', 'Dashboard - SIMASERVIS')

@section('isi')
    <h4>Selamat datang, {{ auth()->user()->name }}</h4>
    <p class="text-muted">Peran Anda: {{ ucfirst(auth()->user()->role) }}</p>
@endsection