<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('login');
    }

    private function redirectByHierarchy(User $user)
    {
        $keahlian = (string) ($user->keahlian ?? '');

        // 1. Hirarki Tertinggi: Gugus TA / Admin
        if (in_array($user->role, ['admin', 'gugus_ta'], true) || str_contains($keahlian, 'Gugus TA')) {
            return redirect()->route('gugusta.dashboard');
        }

        // 2. Hirarki Kedua: Koorprodi
        if (in_array($user->role, ['koorprodi', 'kaprodi'], true) || str_contains($keahlian, 'Koorprodi')) {
            return redirect()->route('koorprodi.dashboard');
        }

        // 3. Hirarki Dosen Pembimbing
        if (in_array($user->role, ['dosen', 'dospem'], true)) {
            return redirect()->route('dosen.dashboard');
        }

        // 4. Mahasiswa
        return $user->status_verifikasi !== 'approved'
            ? redirect()->route('mahasiswa.status-verifikasi')
            : redirect()->route('mahasiswa.dashboard');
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

            return $this->redirectByHierarchy(Auth::user());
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
