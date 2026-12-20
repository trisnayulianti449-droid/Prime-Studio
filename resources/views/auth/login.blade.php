@extends('layouts.auth')

@section('title', 'Masuk - Prime Studio')

@section('content')
<div class="eyebrow">Selamat Datang Kembali</div>
<h1 class="auth-title">Masuk ke Prime Studio</h1>

<form method="POST" action="{{ route('login.process') }}">
    @csrf

    <div class="mb-3">
        <label for="login" class="form-label">Email / Username</label>
        <div class="input-icon-group">
            <i class="bi bi-person prefix-icon"></i>
            <input type="text" id="login" name="login" value="{{ old('login') }}"
                   class="form-control" placeholder="Email pelanggan atau username admin"
                   required autofocus>
        </div>
    </div>

    <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <div class="input-icon-group">
            <i class="bi bi-lock prefix-icon"></i>
            <input type="password" id="password" name="password"
                   class="form-control" placeholder="Masukkan password" required>
            <button type="button" class="btn-toggle-pass" onclick="togglePassword('password', this)">
                <i class="bi bi-eye"></i>
            </button>
        </div>
    </div>

    <div class="form-check mb-3">
        <input type="checkbox" name="remember" class="form-check-input" id="remember">
        <label class="form-check-label small text-secondary" for="remember">Ingat saya</label>
    </div>

    <button type="submit" class="btn-submit">
        Masuk ke Dashboard <i class="bi bi-box-arrow-in-right"></i>
    </button>

    <p class="text-center text-secondary small mt-3 mb-0">
        Belum punya akun pelanggan?
        <a href="{{ route('register') }}" class="auth-link">Daftar Pelanggan</a>
    </p>
</form>
@endsection