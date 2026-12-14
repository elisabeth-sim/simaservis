@php $p = $sukuCadang ?? null; @endphp

<div class="row">
    <div class="col-md-4 mb-3">
        <label for="kode" class="form-label">Kode</label>
        <input type="text" name="kode" id="kode" maxlength="30"
               pattern="[A-Za-z0-9_\-]+" title="Huruf, angka, strip, dan garis bawah (tanpa spasi)"
               class="form-control @error('kode') is-invalid @enderror"
               value="{{ old('kode', $p?->kode) }}" required>
        @error('kode')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-8 mb-3">
        <label for="nama" class="form-label">Nama</label>
        <input type="text" name="nama" id="nama" maxlength="255"
               class="form-control @error('nama') is-invalid @enderror"
               value="{{ old('nama', $p?->nama) }}" required>
        @error('nama')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="mb-3">
    <label for="kategori" class="form-label">Kategori</label>
    <input type="text" name="kategori" id="kategori" maxlength="50" list="daftar-kategori"
           class="form-control @error('kategori') is-invalid @enderror"
           value="{{ old('kategori', $p?->kategori) }}" required>
    <datalist id="daftar-kategori">
        <option value="RAM">
        <option value="Penyimpanan">
        <option value="Keyboard">
        <option value="Adaptor">
        <option value="Baterai">
        <option value="Pendingin">
        <option value="Layar">
        <option value="Printer">
        <option value="Lainnya">
    </datalist>
    @error('kategori')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label for="stok" class="form-label">Stok</label>
        <input type="number" name="stok" id="stok" min="0" max="100000"
               class="form-control @error('stok') is-invalid @enderror"
               value="{{ old('stok', $p?->stok ?? 0) }}" required>
        @error('stok')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4 mb-3">
        <label for="stok_minimum" class="form-label">Stok minimum</label>
        <input type="number" name="stok_minimum" id="stok_minimum" min="0" max="100000"
               class="form-control @error('stok_minimum') is-invalid @enderror"
               value="{{ old('stok_minimum', $p?->stok_minimum ?? 5) }}" required>
        @error('stok_minimum')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4 mb-3">
        <label for="harga" class="form-label">Harga (Rp)</label>
        <input type="number" name="harga" id="harga" min="0" max="1000000000"
               class="form-control @error('harga') is-invalid @enderror"
               value="{{ old('harga', $p?->harga ?? 0) }}" required>
        @error('harga')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<button type="submit" class="btn btn-primary">Simpan</button>
<a href="{{ route('suku-cadang.index') }}" class="btn btn-secondary">Batal</a>