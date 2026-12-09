<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CekVerifikasiMahasiswa
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if ($user && $user->role === 'mahasiswa' && $user->status_verifikasi !== 'approved') {
            return redirect()->route('mahasiswa.status-verifikasi');
        }

        return $next($request);
    }
}
