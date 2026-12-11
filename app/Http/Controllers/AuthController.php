<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return $this->showFormLogin();
    }

    public function showFormLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => ['required', 'string'], // Bisa diisi Email ATAU NIP
            'password' => ['required', 'string'],
        ], [
            'email.required'    => 'Email atau NIP wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $loginInput = trim($request->email);
        $remember   = $request->has('remember');

        // Deteksi otomatis: kalau formatnya email cek kolom 'email', kalau angka cek kolom 'nip'
        $fieldType = filter_var($loginInput, FILTER_VALIDATE_EMAIL) ? 'email' : 'nip';

        if (Auth::attempt([$fieldType => $loginInput, 'password' => $request->password], $remember)) {
            $request->session()->regenerate();
            $user = Auth::user();

            // Arahkan sesuai role & status verifikasi user di database
            return match ($user->role) {
                'admin', 'gugus_ta'    => redirect()->route('gugusta.dashboard'),
                'koorprodi', 'kaprodi' => redirect()->route('koorprodi.dashboard'),
                'dosen', 'dospem'      => redirect()->route('dosen.dashboard'),
                default                => $user->status_verifikasi !== 'approved'
                    ? redirect()->route('mahasiswa.status-verifikasi')
                    : redirect()->route('mahasiswa.dashboard'),
            };
        }

        return back()->withErrors([
            'email' => 'Email/NIP atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}