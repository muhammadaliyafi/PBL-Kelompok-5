<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CekHakAksesDosen
{
    public function handle(Request $request, Closure $next, string $aksesWajib): Response
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        // 1. Cek akses ke halaman Dosen Pembimbing
        if ($aksesWajib === 'dosen') {
            $bolehDosen = in_array($user->role, ['dosen', 'dospem', 'gugus_ta', 'koorprodi', 'admin']);
            if (!$bolehDosen) {
                return redirect()->route('mahasiswa.dashboard')->with('error', 'Akses khusus Dosen.');
            }
        }

        // 2. Cek akses ke halaman Gugus TA
        if ($aksesWajib === 'gugus_ta') {
            $bolehGugus = in_array($user->role, ['admin', 'gugus_ta'])
                || ($user->keahlian === 'Dosen Pembimbing & Gugus TA');

            if (!$bolehGugus) {
                return redirect()->route('dosen.dashboard')
                    ->with('error', 'Akses ditolak! Anda tidak memiliki hak akses Admin Gugus TA.');
            }
        }

        // 3. Cek akses ke halaman Koordinator Prodi
        if ($aksesWajib === 'koorprodi') {
            $bolehKoor = in_array($user->role, ['koorprodi', 'kaprodi'])
                || ($user->keahlian === 'Dosen Pembimbing & Koorprodi');

            if (!$bolehKoor) {
                return redirect()->route('dosen.dashboard')
                    ->with('error', 'Akses ditolak! Halaman ini khusus Koordinator Prodi.');
            }
        }

        return $next($request);
    }
}
