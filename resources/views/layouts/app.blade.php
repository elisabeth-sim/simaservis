<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', 'SIMASERVIS')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/tema.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="latar-app">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('dashboard') }}">SIMASERVIS</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuUtama">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menuUtama">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
                    </li>

                    @if (auth()->user()->role === 'admin')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('pengguna.index') }}">Pengguna</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('pelanggan.index') }}">Pelanggan</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('tiket.index') }}">Tiket Servis</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('suku-cadang.index') }}">Suku Cadang</a>
                        </li>
                    @endif

                    @if (in_array(auth()->user()->role, ['admin', 'pemilik']))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('laporan.index') }}">Laporan</a>
                        </li>
                    @endif

                    @if (auth()->user()->role === 'teknisi')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('tiket.index') }}">Tiket Saya</a>
                        </li>
                    @endif
                </ul>

                <div class="d-flex align-items-center">
                    <span class="text-white me-3">
                        {{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})
                    </span>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-light btn-sm">Keluar</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        @if (session('sukses'))
            <div class="alert alert-success">{{ session('sukses') }}</div>
        @endif
        @if (session('gagal'))
            <div class="alert alert-danger">{{ session('gagal') }}</div>
        @endif

        @yield('isi')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>