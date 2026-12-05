@extends('layouts.app')

@section('judul', 'Terima Unit - SIMASERVIS')

@section('isi')
    <h4 class="mb-3">Terima Unit Servis</h4>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('tiket.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label for="pelanggan_id" class="form-label">Pelanggan</label>
                    <select name="pelanggan_id" id="pelanggan_id"
                            class="form-select @error('pelanggan_id') is-invalid @enderror" required>
                        <option value="">-- Pilih pelanggan --</option>
                        @foreach ($pelanggan as $p)
                            <option value="{{ $p->id }}" @selected(old('pelanggan_id') == $p->id)>
                                {{ $p->nama }} - {{ $p->no_hp }}
                            </option>
                        @endforeach
                    </select>
                    @error('pelanggan_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text">
                        Pelanggan baru? <a href="{{ route('pelanggan.create') }}">Tambah pelanggan dulu</a>.
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="jenis_perangkat" class="form-label">Jenis perangkat</label>
                        <select name="jenis_perangkat" id="jenis_perangkat"
                                class="form-select @error('jenis_perangkat') is-invalid @enderror" required>
                            <option value="">-- Pilih jenis --</option>
                            @foreach ($jenisPerangkat as $j)
                                <option value="{{ $j }}" @selected(old('jenis_perangkat') == $j)>{{ $j }}</option>
                            @endforeach
                        </select>
                        @error('jenis_perangkat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="merek" class="form-label">Merek</label>
                        <input type="text" name="merek" id="merek" maxlength="50"
                               class="form-control @error('merek') is-invalid @enderror"
                               value="{{ old('merek') }}" required>
                        @error('merek')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="no_seri" class="form-label">Nomor seri (opsional)</label>
                    <input type="text" name="no_seri" id="no_seri" maxlength="100"
                           class="form-control @error('no_seri') is-invalid @enderror"
                           value="{{ old('no_seri') }}">
                    @error('no_seri')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="keluhan" class="form-label">Keluhan</label>
                    <textarea name="keluhan" id="keluhan" rows="3" maxlength="1000"
                              class="form-control @error('keluhan') is-invalid @enderror" required>{{ old('keluhan') }}</textarea>
                    @error('keluhan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="kelengkapan" class="form-label">Kelengkapan yang dibawa (opsional)</label>
                    <input type="text" name="kelengkapan" id="kelengkapan" maxlength="255"
                           placeholder="Contoh: charger, tas"
                           class="form-control @error('kelengkapan') is-invalid @enderror"
                           value="{{ old('kelengkapan') }}">
                    @error('kelengkapan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="foto" class="form-label">Foto unit (opsional, maks. 2 MB)</label>
                    <input type="file" name="foto" id="foto" accept="image/jpeg,image/png,image/webp"
                           class="form-control @error('foto') is-invalid @enderror">
                    @error('foto')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Terima Unit</button>
                <a href="{{ route('tiket.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection