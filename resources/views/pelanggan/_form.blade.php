@php $p = $pelanggan ?? null; @endphp

<div class="mb-3">
    <label for="nama" class="form-label">Nama</label>
    <input type="text" name="nama" id="nama" maxlength="255"
           class="form-control @error('nama') is-invalid @enderror"
           value="{{ old('nama', $p?->nama) }}" required>
    @error('nama')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="no_hp" class="form-label">No. HP</label>
    <input type="tel" name="no_hp" id="no_hp"
           pattern="(\+62|62|0)8[0-9]{8,12}" title="Contoh: 081234567890"
           class="form-control @error('no_hp') is-invalid @enderror"
           value="{{ old('no_hp', $p?->no_hp) }}" required>
    @error('no_hp')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="email" class="form-label">Email (opsional)</label>
    <input type="email" name="email" id="email" maxlength="255"
           class="form-control @error('email') is-invalid @enderror"
           value="{{ old('email', $p?->email) }}">
    @error('email')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="alamat" class="form-label">Alamat (opsional)</label>
    <textarea name="alamat" id="alamat" rows="3" maxlength="500"
              class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat', $p?->alamat) }}</textarea>
    @error('alamat')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<button type="submit" class="btn btn-primary">Simpan</button>
<a href="{{ route('pelanggan.index') }}" class="btn btn-secondary">Batal</a>