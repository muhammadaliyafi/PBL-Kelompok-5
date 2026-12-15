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
        if ($user->status_verifikasi !== 'approved') {
            return redirect()->route('mahasiswa.status-verifikasi');
        }

        return redirect()->route('mahasiswa.dashboard');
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
                // User sudah terdaftar di database (misal sudah didaftarkan Gugus TA atau pernah login)
                $user->update([
                    'google_id' => $googleUser->id,
                    'email'     => $email,
                    'nama'      => $user->nama ?: $cleanName,
                    'nim'       => ($user->nim === '-' || empty($user->nim)) ? $nim : $user->nim,
                ]);
            } else {
                // 4A. JIKA EMAIL @politala.ac.id BELUM DIDAFTARKAN GUGUS TA -> TOLAK OTOMATIS
                if ($isDosen) {
                    return redirect()->route('login')->with(
                        'error',
                        'Akses ditolak! Email dosen (' . $email . ') belum terdaftar di sistem. Silakan hubungi Gugus TA untuk aktivasi akun.'
                    );
                }

                // 4B. USER BARU KHUSUS MAHASISWA: FILTER ANGKATAN NIM (LAPISAN 1)
                if ($isMahasiswa) {
                    if (empty($nim) || strlen($nim) < 2) {
                        return redirect()->route('login')->with('error', 'Akses ditolak! NIM tidak terdeteksi pada akun Google kampus Anda.');
                    }

                    $tahunAngkatan = (int) ('20' . substr($nim, 0, 2)); // Contoh: "25..." -> 2025
                    $tahunSekarang = 2027;
                    // Otomatis mengikuti tahun berjalan

                    // Tolak otomatis jika belum mencapai minimal 2 tahun studi (4 semester)
                    if (($tahunSekarang - $tahunAngkatan) < 2) {
                        return redirect()->route('login')->with(
                            'error',
                            "Akses ditolak! Mahasiswa angkatan {$tahunAngkatan} belum memenuhi syarat minimal 4 semester untuk mengajukan Tugas Akhir."
                        );
                    }
                }

                // Lolos filter angkatan -> Daftarkan mahasiswa dengan status 'pending'
                $user = User::create([
                    'nama'              => $cleanName,
                    'email'             => $email,
                    'google_id'         => $googleUser->id,
                    'role'              => 'mahasiswa',
                    'nim'               => $nim,
                    'password'          => bcrypt($nim ?: str()->random(16)),
                    'status_verifikasi' => 'pending',
                ]);
            }

            // 5. AKTIFKAN SESSION LOGIN
            Auth::login($user);

            // 6. REDIRECT SESUAI HIRARKI PERAN TERTINGGI
            return $this->redirectByHierarchy($user);
        } catch (Exception $e) {
            return redirect()->route('login')->with('error', 'Gagal masuk menggunakan akun Google: ' . $e->getMessage());
        }
    }
}
