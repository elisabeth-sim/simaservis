@php
    $p = $pengguna ?? null;
    $diriSendiri = $p && (int) $p->id === (int) auth()->id();
    $aktif = old() ? old('aktif') : ($p?->aktif ?? true);
@endphp

<div class="mb-3">
    <label for="name" class="form-label">Nama lengkap</label>
    <input type="text" name="name" id="name" maxlength="255"
           class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $p?->name) }}" required>
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="username" class="form-label">Username</label>
        <input type="text" name="username" id="username" minlength="4" maxlength="50"
               pattern="[A-Za-z0-9_\-]+" title="Huruf, angka, strip, dan garis bawah (tanpa spasi)"
               class="form-control @error('username') is-invalid @enderror"
               value="{{ old('username', $p?->username) }}" required>
        @error('username')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="email" class="form-label">Email (opsional)</label>
        <input type="email" name="email" id="email" maxlength="255"
               class="form-control @error('email') is-invalid @enderror"
               value="{{ old('email', $p?->email) }}">
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="mb-3">
    <label for="role" class="form-label">Peran</label>
    @if ($diriSendiri)
        <input type="hidden" name="role" value="{{ $p->role }}">
        <input type="text" class="form-control" value="{{ ucfirst($p->role) }}" disabled>
        <div class="form-text">Anda tidak bisa mengubah peran akun sendiri.</div>
    @else
        <select name="role" id="role" class="form-select @error('role') is-invalid @enderror" required>
            <option value="">-- Pilih peran --</option>
            @foreach ($peran as $r)
                <option value="{{ $r }}" @selected(old('role', $p?->role) === $r)>{{ ucfirst($r) }}</option>
            @endforeach
        </select>
        @error('role')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    @endif
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="password" class="form-label">
            {{ $p ? 'Password baru (kosongkan jika tidak diganti)' : 'Password' }}
        </label>
        <input type="password" name="password" id="password" minlength="8"
               class="form-control @error('password') is-invalid @enderror"
               {{ $p ? '' : 'required' }}>
        @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        <div class="form-text">Minimal 8 karakter.</div>
    </div>

    <div class="col-md-6 mb-3">
        <label for="password_confirmation" class="form-label">Ulangi password</label>
        <input type="password" name="password_confirmation" id="password_confirmation" minlength="8"
               class="form-control" {{ $p ? '' : 'required' }}>
    </div>
</div>

@unless ($diriSendiri)
    <div class="form-check mb-3">
        <input type="checkbox" name="aktif" id="aktif" value="1" class="form-check-input" @checked($aktif)>
        <label for="aktif" class="form-check-label">Akun aktif</label>
    </div>
@endunless

<button type="submit" class="btn btn-primary">Simpan</button>
<a href="{{ route('pengguna.index') }}" class="btn btn-secondary">Batal</a>