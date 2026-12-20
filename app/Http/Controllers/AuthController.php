<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return Auth::user()->role === 'admin'
                ? redirect()->route('admin.dashboard')
                : redirect()->route('pelanggan.dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'login.required' => 'Username atau Email wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $loginValue = trim($credentials['login']);
        $password = $credentials['password'];
        $remember = $request->boolean('remember');

        // Coba login berdasarkan email terlebih dahulu, lalu username
        $authenticated = false;

        if (str_contains($loginValue, '@')) {
            $authenticated = Auth::attempt(['email' => $loginValue, 'password' => $password], $remember);
        }

        if (! $authenticated) {
            $authenticated = Auth::attempt(['username' => $loginValue, 'password' => $password], $remember);
        }

        if (! $authenticated) {
            $authenticated = Auth::attempt(['email' => $loginValue, 'password' => $password], $remember);
        }

        if ($authenticated) {
            $request->session()->regenerate();

            return Auth::user()->role === 'admin'
                ? redirect()->intended(route('admin.dashboard'))
                : redirect()->intended(route('pelanggan.dashboard'));
        }

        return back()
            ->withErrors(['login' => 'Username/Email atau password salah.'])
            ->onlyInput('login');
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('login');
        }

        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'username' => ['required', 'string', 'max:100', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'no_whatsapp' => ['required', 'regex:/^[0-9]+$/', 'max:20'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah digunakan. Silakan pilih yang lain.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar. Silakan gunakan email lain.',
            'no_whatsapp.required' => 'Nomor telepon wajib diisi.',
            'no_whatsapp.regex' => 'Nomor telepon hanya boleh berisi angka.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        User::create([
            'name' => $data['username'],
            'username' => $data['username'],
            'email' => $data['email'],
            'no_whatsapp' => $data['no_whatsapp'],
            'password' => Hash::make($data['password']),
            'role' => 'pelanggan',
        ]);

        // Setelah registrasi langsung diarahkan ke halaman login
        return redirect()->route('login')
            ->with('success', 'Registrasi pelanggan berhasil! Silakan masuk menggunakan akun Anda.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah logout.');
    }
}