@extends('layouts.auth')

@section('title', 'Daftar Pelanggan - Prime Studio')

@section('content')
<div class="eyebrow">Pendaftaran Pelanggan</div>
<h1 class="auth-title">Buat Akun Pelanggan</h1>
<p class="auth-desc">
    Lengkapi data di bawah ini untuk mulai melakukan booking sesi foto di Prime Studio.
</p>

<form method="POST" action="{{ route('register.process') }}">
    @csrf

    <div class="mb-3">
        <label for="username" class="form-label">Username</label>
        <div class="input-icon-group">
            <i class="bi bi-person prefix-icon"></i>
            <input type="text" id="username" name="username" value="{{ old('username') }}"
                   class="form-control @error('username') is-invalid @enderror"
                   placeholder="Contoh: budisantoso" required autofocus>
        </div>
        @error('username')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <div class="input-icon-group">
            <i class="bi bi-envelope prefix-icon"></i>
            <input type="email" id="email" name="email" value="{{ old('email') }}"
                   class="form-control @error('email') is-invalid @enderror"
                   placeholder="nama@email.com" required>
        </div>
        @error('email')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="no_whatsapp" class="form-label">No. Telepon</label>
        <div class="input-icon-group">
            <i class="bi bi-telephone prefix-icon"></i>
            <input type="text" id="no_whatsapp" name="no_whatsapp" value="{{ old('no_whatsapp') }}"
                   class="form-control @error('no_whatsapp') is-invalid @enderror"
                   placeholder="081234567890" inputmode="numeric" pattern="[0-9]+"
                   oninput="this.value = this.value.replace(/[^0-9]/g, '')" required>
        </div>
        @error('no_whatsapp')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <div class="input-icon-group">
            <i class="bi bi-lock prefix-icon"></i>
            <input type="password" id="password" name="password"
                   class="form-control @error('password') is-invalid @enderror"
                   placeholder="Minimal 6 karakter" required>
            <button type="button" class="btn-toggle-pass" onclick="togglePassword('password', this)">
                <i class="bi bi-eye"></i>
            </button>
        </div>
        @error('password')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-4">
        <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
        <div class="input-icon-group">
            <i class="bi bi-shield-lock prefix-icon"></i>
            <input type="password" id="password_confirmation" name="password_confirmation"
                   class="form-control" placeholder="Ulangi password" required>
            <button type="button" class="btn-toggle-pass" onclick="togglePassword('password_confirmation', this)">
                <i class="bi bi-eye"></i>
            </button>
        </div>
    </div>

    <button type="submit" class="btn-submit">
        Daftar Sekarang <i class="bi bi-arrow-right"></i>
    </button>

    <p class="text-center text-secondary small mt-3 mb-0">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="auth-link">Masuk di sini</a>
    </p>
</form>
@endsection