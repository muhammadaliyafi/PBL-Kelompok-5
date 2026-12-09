<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Exception;

class GoogleController extends Controller
{
    // 1. Mengarahkan pengguna ke halaman OAuth Google
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    // 2. Menerima data kembalian (callback) dari Google
    public function handleGoogleCallback()
    {
        try {
            /** @var \Laravel\Socialite\Two\AbstractProvider $driver */
            $driver = Socialite::driver('google');
            $googleUser = $driver->stateless()->user();
            $email = $googleUser->email;

            // 1. VALIDASI DOMAIN KAMPUS (Dosen & Mahasiswa)
            $isMahasiswa = str_ends_with($email, '@mhs.politala.ac.id');
            $isDosen     = str_ends_with($email, '@politala.ac.id');

            if (!$isMahasiswa && !$isDosen) {
                return redirect()->route('login')->with('error', 'Akses ditolak! Silakan gunakan email resmi kampus Politala.');
            }

            // 2. OTOMATIS PISAHKAN NIM & NAMA KHUSUS MAHASISWA
            $rawName = trim($googleUser->name);
            $nim = null;
            $cleanName = $rawName;

            if ($isMahasiswa && preg_match('/^(\d+)\s+(.+)$/', $rawName, $matches)) {
                $nim = $matches[1]; // Ambil angka NIM
                $cleanName = ucwords(strtolower($matches[2])); // Format: "Muhammad Ali Yafi"
            }

            // 3. PENGECEKAN USER DI DATABASE (Berdasarkan google_id, email, ATAU nim)
            $user = User::where('google_id', $googleUser->id)
                ->orWhere('email', $email)
                ->when($isMahasiswa && !empty($nim), function ($query) use ($nim) {
                    return $query->orWhere('nim', $nim);
                })
                ->first();

            if ($user) {
                // User sudah terdaftar di database (misal sudah di-import Gugus TA atau pernah login)
                $user->update([
                    'google_id' => $googleUser->id,
                    'email'     => $email,
                    'nama'      => $user->nama ?: $cleanName,
                    'nim'       => ($user->nim === '-' || empty($user->nim)) ? $nim : $user->nim,
                ]);
            } else {
                // 4. USER BARU: FILTER ANGKATAN NIM KHUSUS MAHASISWA (LAPISAN 1)
                if ($isMahasiswa) {
                    if (empty($nim) || strlen($nim) < 2) {
                        return redirect()->route('login')->with('error', 'Akses ditolak! NIM tidak terdeteksi pada akun Google kampus Anda.');
                    }

                    $tahunAngkatan = (int) ('20' . substr($nim, 0, 2)); // Contoh: "25..." -> 2025
                    $tahunSekarang = 2027;                // Otomatis tahun berjalan (2026)

                    // Tolak otomatis jika belum mencapai minimal 2 tahun studi (4 semester)
                    if (($tahunSekarang - $tahunAngkatan) < 2) {
                        return redirect()->route('login')->with(
                            'error',
                            "Akses ditolak! Mahasiswa angkatan {$tahunAngkatan} belum memenuhi syarat minimal 4 semester untuk mengajukan Tugas Akhir."
                        );
                    }
                }

                // Lolos filter angkatan -> Daftarkan dengan status 'pending' (untuk mahasiswa) atau 'approved' (untuk dosen)
                $role = $isDosen ? 'dospem' : 'mahasiswa';

                $user = User::create([
                    'nama'              => $cleanName,
                    'email'             => $email,
                    'google_id'         => $googleUser->id,
                    'role'              => $role,
                    'nim'               => $nim,
                    'password'          => bcrypt($nim ?: str()->random(16)),
                    'status_verifikasi' => $isMahasiswa ? 'pending' : 'approved',
                ]);
            }

            // 5. AKTIFKAN SESSION LOGIN
            Auth::login($user);

            // 6. REDIRECT SESUAI ROLE & STATUS VERIFIKASI
            switch ($user->role) {
                case 'admin':
                case 'gugus_ta':
                    return redirect()->route('gugusta.dashboard');

                case 'koorprodi':
                case 'kaprodi':
                    return redirect()->route('koorprodi.dashboard');

                case 'dospem':
                case 'dosen':
                    return redirect()->route('dosen.dashboard');

                default:
                    if ($user->status_verifikasi !== 'approved') {
                        return redirect()->route('mahasiswa.status-verifikasi');
                    }
                    return redirect()->route('mahasiswa.dashboard');
            }
        } catch (Exception $e) {
            return redirect()->route('login')->with('error', 'Gagal masuk menggunakan akun Google: ' . $e->getMessage());
        }
    }
}
