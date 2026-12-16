<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Http\Request;

// Import Controller Gugus TA & Auth
use App\Http\Controllers\ArsipController;
use App\Models\BankTopik;
use App\Http\Controllers\AuthController;
use App\Http\Middleware\CekHakAksesDosen;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Dosen\VerifikasiController as DosenVerifikasiController;

// Controller Mahasiswa
use App\Http\Controllers\Mahasiswa\DashboardController as MahasiswaDashboardController;
use App\Http\Controllers\Mahasiswa\PengajuanTopikController;
use App\Http\Controllers\Mahasiswa\PengajuanJudulController;
use App\Http\Middleware\CekVerifikasiMahasiswa;

// Controller Gugus TA
use App\Http\Controllers\GugusTA\DashboardController as GugusTADashboardController;
use App\Http\Controllers\GugusTA\MahasiswaController;
use App\Http\Controllers\GugusTA\VerifikasiController;
use App\Http\Controllers\GugusTA\DosenController;
use App\Http\Controllers\GugusTA\PlotingController;
use App\Http\Controllers\GugusTA\BankTopikController;
use App\Http\Controllers\GugusTA\ArsipJudulController;
use App\Http\Controllers\GugusTA\GugusAhpController;



// Import Controller Koorprodi
use App\Http\Controllers\Koorprodi\DashboardController as KoorprodiDashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes - SiPETA Application
|--------------------------------------------------------------------------
*/

// ==========================================
// 1. ROUTE PUBLIC / AUTENTIKASI / GOOGLE SSO
// ==========================================
Route::get('/', function () {
    if (Auth::check()) {
        $user = Auth::user();
        $keahlian = (string) ($user->keahlian ?? '');

        if (in_array($user->role, ['admin', 'gugus_ta'], true) || str_contains($keahlian, 'Gugus TA')) {
            return redirect()->route('gugusta.dashboard');
        }
        if (in_array($user->role, ['koorprodi', 'kaprodi'], true) || str_contains($keahlian, 'Koorprodi')) {
            return redirect()->route('koorprodi.dashboard');
        }
        if (in_array($user->role, ['dosen', 'dospem'], true)) {
            return redirect()->route('dosen.dashboard');
        }

        return $user->status_verifikasi !== 'approved'
            ? redirect()->route('mahasiswa.status-verifikasi')
            : redirect()->route('mahasiswa.dashboard');
    }
    return view('login');
})->name('login');
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login.form');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Route Google SSO
Route::get('/auth/google', [GoogleController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);

Route::get('/pilih-role', [AuthController::class, 'showSelectRole'])->name('select.role');
Route::post('/pilih-role', [AuthController::class, 'setRole'])->name('set.role');


// ==========================================
// 2. ROUTE MAHASISWA
// ==========================================
Route::middleware(['auth'])->get('/mahasiswa/status-verifikasi', function () {
    $user = Auth::user();
    if ($user->role !== 'mahasiswa' || $user->status_verifikasi === 'approved') {
        return redirect()->route('mahasiswa.dashboard');
    }
    return view('mahasiswa.status_verifikasi', compact('user'));
})->name('mahasiswa.status-verifikasi');

Route::middleware(['auth', CekVerifikasiMahasiswa::class])->group(function () {

    // Dashboard Mahasiswa
    Route::get('/mahasiswa/dashboard', function () {
        $userId = Auth::id();

        $topikDipilih = DB::table('pengajuan_topiks')
            ->where('user_id', $userId)
            ->latest()
            ->first();

        $ploting = DB::table('plotings')
            ->join('users', 'plotings.dospem_id', '=', 'users.id')
            ->where('plotings.mahasiswa_id', $userId)
            ->select('plotings.*', 'users.nama as nama_dospem', 'users.nip as nip_dospem')
            ->first();

        $pengajuanJudul = DB::table('pengajuan_juduls')
            ->where('user_id', $userId)
            ->latest()
            ->first();

        $currentStep = 1;
        if ($topikDipilih) {
            $currentStep = 2;
        }
        if ($pengajuanJudul) {
            $currentStep = 3;
        }

        return view('mahasiswa.dashboard', compact('topikDipilih', 'ploting', 'pengajuanJudul', 'currentStep'));
    })->name('mahasiswa.dashboard');

    // Halaman Pengajuan Topik
    Route::get('/mahasiswa/pengajuan-topik', function (Request $request) {
        $userId = Auth::id();
        $topikDipilih = DB::table('pengajuan_topiks')->where('user_id', $userId)->latest()->first();
        $isRehitung = $request->query('rehitung') == 1;
        $hasilSpk = session('hasil_spk') ?? session('hasil_spk_permanen');

        $ploting = DB::table('plotings')
            ->join('users', 'plotings.dospem_id', '=', 'users.id')
            ->where('plotings.mahasiswa_id', $userId)
            ->select('plotings.*', 'users.nama as nama_dospem', 'users.nip as nip_dospem')
            ->first();

        // Hanya anggap judul mengunci topik jika statusnya TIDAK ditolak
        $pengajuanJudul = DB::table('pengajuan_juduls')
            ->where('user_id', $userId)
            ->whereNotIn('status', ['Ditolak', 'Ditolak Dospem', 'Ditolak Gugus TA'])
            ->latest()
            ->first();

        // Ambil Master Topik Aktif langsung dari database Bank Topik (Gugus TA)
        $alternatif = BankTopik::getMasterAlternatif();

        // Hapus cache hasil SPK lama di session jika daftar topik aktif berubah
        if (!empty($hasilSpk)) {
            $kodeSession = array_column($hasilSpk, 'kode');
            $kodeAktif   = array_keys($alternatif);
            sort($kodeSession);
            sort($kodeAktif);

            if ($kodeSession !== $kodeAktif) {
                session()->forget(['hasil_spk', 'hasil_spk_permanen']);
                $hasilSpk = null;
            }
        }

        // Jika topik yang dipilih mahasiswa sebelumnya sudah dinonaktifkan Gugus TA, tetap muat detailnya agar batas minimum tidak hilang
        if ($topikDipilih && !$isRehitung && !isset($alternatif[$topikDipilih->kode_topik])) {
            $topikLama = BankTopik::where('kode_topik', $topikDipilih->kode_topik)->first();
            if ($topikLama) {
                $alternatif[$topikLama->kode_topik] = [
                    'nama'          => $topikLama->nama_topik,
                    'deskripsi'     => $topikLama->deskripsi,
                    'matkul'        => $topikLama->matkul_prasyarat ?? [],
                    'batas_minimum' => $topikLama->batas_minimum ?? [],
                    'biaya'         => (int) ($topikLama->estimasi_biaya ?? 2),
                ];
            }
        }

        // Rekonstruksi otomatis peringkat SPK jika session kosong tapi mahasiswa sudah punya data di DB
        if (empty($hasilSpk) && $topikDipilih && count($alternatif) > 0) {
            $nilaiDb = DB::table('nilai_prasyarats')->where('user_id', $userId)->get()->groupBy('kode_topik');
            if ($nilaiDb->isNotEmpty()) {
                $ahp = DB::table('bobot_ahp')->first();
                $w1 = floatval($ahp->bobot_minat ?? 0.3333);
                $w2 = floatval($ahp->bobot_nilai ?? 0.3333);
                $w3 = floatval($ahp->bobot_biaya ?? 0.3334);
                $savedMinat = session('kuesioner_minat', []);

                $matriksX = [];
                foreach ($alternatif as $kode => $alt) {
                    $c1 = floatval($savedMinat[$kode] ?? (($topikDipilih->kode_topik === $kode) ? 5 : 4));
                    $rowsNilai = $nilaiDb->get($kode);
                    $c2 = $rowsNilai ? $rowsNilai->avg('nilai') : 75;
                    $c3 = floatval($alt['biaya'] ?? 2);
                    $matriksX[$kode] = ['kode' => $kode, 'nama' => $alt['nama'], 'c1' => $c1, 'c2' => max($c2, 1), 'c3' => max($c3, 1)];
                }

                $maxC1 = max(array_column($matriksX, 'c1'));
                $maxC2 = max(array_column($matriksX, 'c2'));
                $minC3 = min(array_column($matriksX, 'c3'));

                $hasilSpk = [];
                foreach ($matriksX as $kode => $item) {
                    $r1 = $item['c1'] / $maxC1;
                    $r2 = $item['c2'] / $maxC2;
                    $r3 = $minC3 / $item['c3'];
                    $scoreV = ($r1 * $w1) + ($r2 * $w2) + ($r3 * $w3);

                    if ($scoreV >= 0.85) {
                        $ket = 'Sangat Direkomendasikan';
                        $badge = 'bg-emerald-100 text-emerald-700 border-emerald-300';
                    } elseif ($scoreV >= 0.70) {
                        $ket = 'Direkomendasikan';
                        $badge = 'bg-blue-100 text-blue-700 border-blue-300';
                    } else {
                        $ket = 'Pertimbangan';
                        $badge = 'bg-amber-100 text-amber-700 border-amber-300';
                    }

                    $hasilSpk[] = [
                        'kode'       => $kode,
                        'nama'       => $item['nama'],
                        'keterangan' => $ket,
                        'badgeColor' => $badge,
                        'c1'         => $item['c1'],
                        'c2'         => number_format($item['c2'], 1),
                        'c3'         => $item['c3'],
                        'r1'         => number_format($r1, 3),
                        'r2'         => number_format($r2, 3),
                        'r3'         => number_format($r3, 3),
                        'bobot_ahp'  => ['w1' => $w1, 'w2' => $w2, 'w3' => $w3],
                        'v'          => number_format($scoreV, 4),
                    ];
                }

                usort($hasilSpk, fn($a, $b) => floatval($b['v']) <=> floatval($a['v']));
                session(['hasil_spk_permanen' => $hasilSpk]);
            }
        }
        return view('mahasiswa.pengajuan_topik', compact('topikDipilih', 'isRehitung', 'alternatif', 'ploting', 'pengajuanJudul', 'hasilSpk'));
    })->name('mahasiswa.pengajuan-topik');

    Route::get('/mahasiswa/kuesioner', function () {
        return redirect()->route('mahasiswa.pengajuan-topik', ['rehitung' => 1]);
    })->name('mahasiswa.kuesioner');

    Route::post('/mahasiswa/kuesioner/hitung', function (Request $request) {
        $userId = Auth::id();
        $minat = $request->input('minat', []);
        $nilaiMatkul = $request->input('nilai_matkul', []);
        $anggaran = $request->input('anggaran', []);

        // 1. Ambil Bobot Dinamis hasil perhitungan AHP Gugus TA
        $ahp = DB::table('bobot_ahp')->first();
        $w1 = floatval($ahp->bobot_minat ?? 0.3333); // Bobot Minat (Benefit)
        $w2 = floatval($ahp->bobot_nilai ?? 0.3333); // Bobot Nilai Prasyarat (Benefit)
        $w3 = floatval($ahp->bobot_biaya ?? 0.3334); // Bobot Biaya (Cost)

        // 2. Ambil Master Topik Aktif dari database Bank Topik
        $alternatif = BankTopik::getMasterAlternatif();

        if (empty($alternatif)) {
            return redirect()->route('mahasiswa.pengajuan-topik')
                ->with('error', 'Master Bank Topik masih kosong. Hubungi Gugus TA untuk mengaktifkan topik.');
        }

        // Bersihkan nilai prasyarat lama milik user agar tidak menyisakan kode topik yang sudah dihapus/nonaktif
        DB::table('nilai_prasyarats')->where('user_id', $userId)->delete();

        foreach ($nilaiMatkul as $kodeTopik => $listVal) {
            if (!isset($alternatif[$kodeTopik])) {
                continue;
            }
            foreach ($listVal as $idx => $val) {
                $namaMatkul = $alternatif[$kodeTopik]['matkul'][$idx] ?? ('Matkul ' . ($idx + 1));
                $nilaiVal = floatval($val ?: 75);

                DB::table('nilai_prasyarats')->insert([
                    'user_id'     => $userId,
                    'kode_topik'  => $kodeTopik,
                    'nama_matkul' => $namaMatkul,
                    'nilai'       => $nilaiVal,
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ]);
            }
        }

        // 3. Kumpulkan Matriks Keputusan Awal (X)
        $matriksX = [];
        foreach ($alternatif as $kode => $alt) {
            $c1 = floatval($minat[$kode] ?? 3);

            $listNilai = $nilaiMatkul[$kode] ?? [75, 75, 75];
            $sumMatkul = 0;
            foreach ($listNilai as $val) {
                $sumMatkul += floatval($val ?: 75);
            }
            $c2 = $sumMatkul / max(count($listNilai), 1);

            if (is_array($anggaran)) {
                $c3 = floatval($anggaran[$kode] ?? $alt['biaya']);
            } else {
                $c3 = floatval($alt['biaya']);
            }

            $matriksX[$kode] = [
                'kode' => $kode,
                'nama' => $alt['nama'],
                'c1'   => max($c1, 1),
                'c2'   => max($c2, 1),
                'c3'   => max($c3, 1),
            ];
        }

        // 4. Cari Nilai Max (Benefit) & Min (Cost) untuk Normalisasi SAW (R)
        $maxC1 = max(array_column($matriksX, 'c1'));
        $maxC2 = max(array_column($matriksX, 'c2'));
        $minC3 = min(array_column($matriksX, 'c3'));

        // 5. Hitung Normalisasi (R) dan Nilai Preferensi Akhir (V = sum(w_j * r_ij))
        $hasilSpk = [];
        foreach ($matriksX as $kode => $item) {
            $r1 = $item['c1'] / $maxC1; // Benefit
            $r2 = $item['c2'] / $maxC2; // Benefit
            $r3 = $minC3 / $item['c3']; // Cost

            $scoreV = ($r1 * $w1) + ($r2 * $w2) + ($r3 * $w3);
            $scoreVFormatted = number_format($scoreV, 4);

            if ($scoreV >= 0.85) {
                $ket = 'Sangat Direkomendasikan';
                $badge = 'bg-emerald-100 text-emerald-700 border-emerald-300';
            } elseif ($scoreV >= 0.70) {
                $ket = 'Direkomendasikan';
                $badge = 'bg-blue-100 text-blue-700 border-blue-300';
            } else {
                $ket = 'Pertimbangan';
                $badge = 'bg-amber-100 text-amber-700 border-amber-300';
            }

            $hasilSpk[] = [
                'kode'       => $kode,
                'nama'       => $item['nama'],
                'keterangan' => $ket,
                'badgeColor' => $badge,
                'c1'         => $item['c1'],
                'c2'         => number_format($item['c2'], 1),
                'c3'         => $item['c3'],
                'r1'         => number_format($r1, 3),
                'r2'         => number_format($r2, 3),
                'r3'         => number_format($r3, 3),
                'bobot_ahp'  => ['w1' => $w1, 'w2' => $w2, 'w3' => $w3],
                'v'          => $scoreVFormatted,
            ];
        }

        usort($hasilSpk, function ($a, $b) {
            return floatval($b['v']) <=> floatval($a['v']);
        });

        session([
            'hasil_spk_permanen' => $hasilSpk,
            'kuesioner_minat'    => $minat,
        ]);

        return redirect()->route('mahasiswa.pengajuan-topik', ['rehitung' => 1])->with('hasil_spk', $hasilSpk);
    })->name('mahasiswa.kuesioner.hitung');

    Route::post('/mahasiswa/kuesioner/pilih', function (Request $request) {
        $userId = Auth::id();
        $kodeTopik = $request->input('kode_topik');
        $nilaiV = $request->input('nilai_v') ?? '0.850';

        // Validasi ke database: pastikan topik masih ada dan berstatus 'Aktif'
        $topikValid = BankTopik::where('kode_topik', $kodeTopik)
            ->where('status', 'Aktif')
            ->first();

        if (!$topikValid) {
            session()->forget(['hasil_spk', 'hasil_spk_permanen']);
            return redirect()->route('mahasiswa.pengajuan-topik', ['rehitung' => 1])
                ->with('error', 'Maaf, topik "' . $request->input('nama_topik') . '" sudah dinonaktifkan oleh Gugus TA. Silakan isi ulang kuesioner untuk topik yang aktif.');
        }

        $dataInsert = [
            'user_id'    => $userId,
            'kode_topik' => $topikValid->kode_topik,
            'nama_topik' => $topikValid->nama_topik,
            'status'     => 'Dipilih',
            'updated_at' => now(),
            'created_at' => now(),
        ];

        if (Schema::hasColumn('pengajuan_topiks', 'nilai_preferensi')) {
            $dataInsert['nilai_preferensi'] = $nilaiV;
        }
        if (Schema::hasColumn('pengajuan_topiks', 'nilai_v')) {
            $dataInsert['nilai_v'] = $nilaiV;
        }

        DB::table('pengajuan_topiks')->updateOrInsert(
            ['user_id' => $userId],
            $dataInsert
        );

        return redirect()->route('mahasiswa.pengajuan-topik')->with('success', 'Topik "' . $topikValid->nama_topik . '" berhasil diajukan!');
    })->name('mahasiswa.kuesioner.pilih');

    Route::delete('/mahasiswa/pengajuan-topik/batal', function () {
        $userId = Auth::id();

        $judulAda = DB::table('pengajuan_juduls')->where('user_id', $userId)->first();
        $statusBolehBatal = [
            'Menunggu Dospem',
            'Menunggu Verifikasi',
            'Revisi',
            'Ditolak',
            'Ditolak Dospem',
            'Ditolak Gugus TA',
        ];

        if ($judulAda && !in_array($judulAda->status, $statusBolehBatal)) {
            return redirect()->route('mahasiswa.pengajuan-topik')
                ->with('error', 'Topik tidak dapat dibatalkan karena judul sedang diperiksa atau sudah disetujui dosen.');
        }

        DB::table('pengajuan_topiks')->where('user_id', $userId)->delete();
        DB::table('pengajuan_juduls')->where('user_id', $userId)->delete();

        return redirect()->route('mahasiswa.pengajuan-topik')->with('success', 'Pengajuan topik berhasil dibatalkan. Anda dapat memilih topik kembali.');
    })->name('mahasiswa.pengajuan-topik.batal');
    // Pengajuan Judul (Mahasiswa)
    Route::get('/mahasiswa/pengajuan-judul', function (Request $request) {
        $userId = Auth::id();

        // 1. Cek apakah mahasiswa sudah memilih Pengajuan Topik
        $topikDipilih = DB::table('pengajuan_topiks')
            ->where('user_id', $userId)
            ->latest()
            ->first();

        if (!$topikDipilih) {
            return redirect()->route('mahasiswa.pengajuan-topik')
                ->with('error', 'Anda harus memilih & mengajukan topik terlebih dahulu!');
        }

        // 2. Cek apakah mahasiswa SUDAH di-ploting Dospem & ambil nama lengkap dosennya
        $ploting = DB::table('plotings')
            ->join('users', 'plotings.dospem_id', '=', 'users.id')
            ->where('plotings.mahasiswa_id', $userId)
            ->select('plotings.*', 'users.nama as nama_dospem', 'users.nip as nip_dospem')
            ->first();

        if (!$ploting) {
            return redirect()->route('mahasiswa.dashboard')
                ->with('error', 'Anda belum di-ploting Dosen Pembimbing oleh Gugus TA. Silakan tunggu.');
        }

        $pengajuanJudul = DB::table('pengajuan_juduls')
            ->where('user_id', $userId)
            ->latest()
            ->first();

        // HANYA status-status ini yang boleh diedit oleh mahasiswa. 
        // ('Menunggu Dospem' & 'Sedang Diperiksa Dospem' sengaja DIHAPUS agar terkunci saat diajukan/diperiksa)
        $statusBolehEdit = [
            'Revisi',
            'Ditolak',
            'Ditolak Dospem',
            'Ditolak Gugus TA',
        ];

        $bolehEdit = !$pengajuanJudul || in_array($pengajuanJudul->status, $statusBolehEdit);
        $isEdit = $request->has('edit') && $bolehEdit;

        return view('mahasiswa.pengajuan_judul', compact('topikDipilih', 'pengajuanJudul', 'isEdit', 'ploting'));
    })->name('mahasiswa.pengajuan-judul');

    Route::post('/mahasiswa/pengajuan-judul/simpan', function (Request $request) {
        $request->validate([
            'judul_ta' => 'required|string|max:255',
            'deskripsi_judul' => 'required|string',
        ]);

        $userId = Auth::id();

        $statusBolehEdit = [
            'Revisi',
            'Ditolak',
            'Ditolak Dospem',
            'Ditolak Gugus TA',
        ];

        // Cek apakah sudah pernah mengajukan dan apakah statusnya masih boleh diubah
        $existing = DB::table('pengajuan_juduls')->where('user_id', $userId)->first();
        if ($existing && !in_array($existing->status, $statusBolehEdit) && $existing->status !== null) {
            return redirect()->route('mahasiswa.pengajuan-judul')
                ->with('error', 'Judul sedang diperiksa dosen atau sudah disetujui, sehingga tidak dapat diubah lagi.');
        }

        $dataSimpan = [
            'user_id'          => $userId,
            'kode_topik'       => $request->input('kode_topik'),
            'nama_topik'       => $request->input('nama_topik'),
            'judul_ta'         => $request->input('judul_ta'),
            'jenis_kasus'      => $request->input('jenis_kasus'),
            'genre_game'       => $request->input('genre_game'),
            'tools_game'       => $request->input('tools_game'),
            'integrasi_sistem' => $request->input('dynamic_tags'),
            'deskripsi_judul'  => $request->input('deskripsi_judul'),
            'status'           => 'Menunggu Dospem',
            'created_at'       => $existing->created_at ?? now(),
            'updated_at'       => now(),
        ];

        // Bersihkan catatan penolakan Gugus TA lama saat mahasiswa mengajukan judul revisi baru
        if (Schema::hasColumn('pengajuan_juduls', 'catatan_gugusta')) {
            $dataSimpan['catatan_gugusta'] = null;
        }
        if (Schema::hasColumn('pengajuan_juduls', 'catatan_gugus_ta')) {
            $dataSimpan['catatan_gugus_ta'] = null;
        }

        DB::table('pengajuan_juduls')->updateOrInsert(
            ['user_id' => $userId],
            $dataSimpan
        );

        return redirect()->route('mahasiswa.pengajuan-judul')->with('success', 'Pengajuan judul Tugas Akhir berhasil disimpan dan dikirim ulang ke Dosen Pembimbing!');
    })->name('mahasiswa.pengajuan-judul.simpan');

    Route::get('/mahasiswa/pengajuan-judul/edit/{id}', function ($id) {
        $userId = Auth::id();
        $existing = DB::table('pengajuan_juduls')->where('user_id', $userId)->first();

        $statusBolehEdit = [
            'Revisi',
            'Ditolak',
            'Ditolak Dospem',
            'Ditolak Gugus TA',
        ];

        if ($existing && !in_array($existing->status, $statusBolehEdit)) {
            return redirect()->route('mahasiswa.pengajuan-judul')
                ->with('error', 'Pengajuan judul sudah terkunci karena sedang diperiksa dosen atau telah disahkan.');
        }

        return redirect()->route('mahasiswa.pengajuan-judul', ['edit' => 1]);
    })->name('mahasiswa.pengajuan-judul.edit');

    Route::delete('/mahasiswa/pengajuan-judul/hapus/{id}', function ($id) {
        $userId = Auth::id();
        $existing = DB::table('pengajuan_juduls')->where('user_id', $userId)->first();

        if ($existing && !in_array($existing->status, ['Revisi', 'Ditolak Gugus TA'])) {
            return redirect()->route('mahasiswa.pengajuan-judul')
                ->with('error', 'Pengajuan judul tidak dapat dibatalkan karena sedang diperiksa atau sudah disahkan.');
        }

        DB::table('pengajuan_juduls')->where('user_id', $userId)->delete();

        return redirect()->route('mahasiswa.pengajuan-judul')->with('success', 'Pengajuan judul berhasil dibatalkan!');
    })->name('mahasiswa.pengajuan-judul.hapus');

    // Status Validasi
    Route::get('/mahasiswa/status-validasi', function () {
        $userId = Auth::id();

        $pengajuanJudul = DB::table('pengajuan_juduls')
            ->where('user_id', $userId)
            ->latest()
            ->first();

        $ploting = DB::table('plotings')
            ->join('users', 'plotings.dospem_id', '=', 'users.id')
            ->where('plotings.mahasiswa_id', $userId)
            ->select('plotings.*', 'users.nama as nama_dospem', 'users.nip as nip_dospem')
            ->first();

        return view('mahasiswa.status_validasi', compact('pengajuanJudul', 'ploting'));
    })->name('mahasiswa.status-validasi');

    // Data Arsip
    Route::get('/mahasiswa/data-arsip', function (Request $request) {
        $search = $request->input('search');
        $topik  = $request->input('topik');
        $tahun  = $request->input('tahun');

        $query = DB::table('arsip_juduls');

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', '%' . $search . '%')
                    ->orWhere('nama', 'like', '%' . $search . '%')
                    ->orWhere('nim', 'like', '%' . $search . '%');
            });
        }

        if (!empty($topik)) {
            $query->where('topik', $topik);
        }

        if (!empty($tahun)) {
            $query->where('tahun', $tahun);
        }

        $arsip = $query->orderBy('tahun', 'desc')->paginate(10);

        $list_topik = DB::table('arsip_juduls')->distinct()->pluck('topik');
        $list_tahun = DB::table('arsip_juduls')->distinct()->orderBy('tahun', 'desc')->pluck('tahun');

        $total_arsip = DB::table('arsip_juduls')->count();

        return view('mahasiswa.data_arsip', compact('arsip', 'list_topik', 'list_tahun', 'total_arsip'));
    })->name('mahasiswa.data-arsip');
});


// ==========================================
// 3. ROUTES DOSEN PEMBIMBING (Semua Dosen Bisa Masuk)
// ==========================================
Route::middleware(['auth', CekHakAksesDosen::class . ':dosen'])->prefix('dosen')->name('dosen.')->group(function () {

    Route::get('/dashboard', function () {
        $dospemId = Auth::id();

        // Samakan logika fallback dengan VerifikasiController jika akun role bukan 'dospem' murni
        if (!$dospemId || (Auth::user()->role ?? '') !== 'dospem') {
            $adaPlotingSendiri = DB::table('plotings')->where('dospem_id', $dospemId)->exists();
            if (!$adaPlotingSendiri) {
                $dospemId = DB::table('plotings')->value('dospem_id') ?? 0;
            }
        }

        // Ambil list ID mahasiswa yang di-ploting ke Dosen ini
        $mahasiswaIds = DB::table('plotings')
            ->where('dospem_id', $dospemId)
            ->pluck('mahasiswa_id');

        $totalBimbingan = $mahasiswaIds->count();

        $pengajuan = DB::table('pengajuan_juduls')
            ->whereIn('user_id', $mahasiswaIds)
            ->get();

        $menungguValidasi = $pengajuan->whereIn('status', ['Menunggu Dospem', 'Menunggu Verifikasi', 'Sedang Diperiksa Dospem'])->count();
        $disetujui        = $pengajuan->whereIn('status', ['Disetujui Dospem', 'ACC Final', 'Disetujui'])->count();
        $perluRevisi      = $pengajuan->whereIn('status', ['Revisi', 'Ditolak', 'Ditolak Dospem', 'Ditolak Gugus TA'])->count();

        // Daftar detail mahasiswa bimbingan
        $mahasiswaBimbingan = DB::table('plotings')
            ->join('users', 'plotings.mahasiswa_id', '=', 'users.id')
            ->leftJoin('pengajuan_topiks', 'pengajuan_topiks.user_id', '=', 'users.id')
            ->leftJoin('pengajuan_juduls', 'pengajuan_juduls.user_id', '=', 'users.id')
            ->where('plotings.dospem_id', $dospemId)
            ->select(
                'users.nama as user_nama',
                'users.nim as user_nim',
                DB::raw('COALESCE(pengajuan_juduls.kode_topik, pengajuan_topiks.kode_topik) as kode_topik'),
                DB::raw('COALESCE(pengajuan_juduls.nama_topik, pengajuan_topiks.nama_topik) as nama_topik'),
                'pengajuan_juduls.id as pengajuan_id',
                'pengajuan_juduls.judul_ta',
                'pengajuan_juduls.status',
                'pengajuan_juduls.created_at'
            )
            ->orderBy('users.nama')
            ->get();

        return view('pages.dashboard', compact(
            'totalBimbingan',
            'menungguValidasi',
            'disetujui',
            'perluRevisi',
            'mahasiswaBimbingan'
        ));
    })->name('dashboard');

    Route::view('/mahasiswa', 'pages.mahasiswa')->name('mahasiswa');
    Route::view('/topik', 'pages.topik')->name('topik');
    Route::get('/arsip', [ArsipController::class, 'index'])->name('arsip');

    // Validasi Judul Dosen
    Route::get('/validasi', [DosenVerifikasiController::class, 'index'])->name('validasi');
    Route::post('/validasi/{id}/periksa', [DosenVerifikasiController::class, 'periksa'])->name('validasi.periksa');
    Route::post('/validasi/{id}/keputusan', [DosenVerifikasiController::class, 'keputusan'])->name('validasi.keputusan');
    Route::post('/validasi/{id}/acc', [DosenVerifikasiController::class, 'acc'])->name('validasi.acc');
    Route::post('/validasi/{id}/tolak', [DosenVerifikasiController::class, 'tolak'])->name('validasi.tolak');
});


// ==========================================
// 4. ROUTES GUGUS TA (Khusus Pemilik Hak Akses Gugus TA)
// ==========================================
Route::middleware(['auth', CekHakAksesDosen::class . ':gugus_ta'])->prefix('gugus-ta')->group(function () {

    Route::get('/dashboard', [GugusTADashboardController::class, 'index'])->name('gugusta.dashboard');
    Route::get('/bank-topik', [BankTopikController::class, 'index'])->name('topik.index');
    Route::post('/bank-topik', [BankTopikController::class, 'store'])->name('topik.store');
    Route::put('/bank-topik/{id}', [BankTopikController::class, 'update'])->name('topik.update');
    Route::delete('/bank-topik/{id}', [BankTopikController::class, 'destroy'])->name('topik.destroy');
    Route::get('/verifikasi', [VerifikasiController::class, 'index'])->name('gugusta.verifikasi');
    Route::get('/verifikasi/{id}/review', [VerifikasiController::class, 'review'])->name('gugusta.verifikasi.review');
    Route::post('/verifikasi/{id}', [VerifikasiController::class, 'prosesVerifikasi'])->name('gugusta.verifikasi.proses');

    Route::get('/pengaturan-ahp', [GugusAhpController::class, 'index'])->name('gugus.ahp.index');
    Route::post('/pengaturan-ahp', [GugusAhpController::class, 'store'])->name('gugus.ahp.store');

    // Data Mahasiswa
    Route::get('/mahasiswa', [MahasiswaController::class, 'index']);
    Route::post('/mahasiswa', [MahasiswaController::class, 'store']);
    Route::post('/mahasiswa/import', [MahasiswaController::class, 'import']);
    Route::get('/mahasiswa/{id}/edit', [MahasiswaController::class, 'edit']);
    Route::put('/mahasiswa/{id}', [MahasiswaController::class, 'update']);
    Route::delete('/mahasiswa/{id}', [MahasiswaController::class, 'destroy']);
    Route::delete('/mahasiswa-delete-all', [MahasiswaController::class, 'deleteAll']);
    Route::post('/mahasiswa/bulk-delete', [MahasiswaController::class, 'bulkDelete']);

    // TAMBAHAN BARU: Verifikasi Kelayakan 4 Semester Mahasiswa Baru
    Route::post('/mahasiswa/{id}/acc-verifikasi', [MahasiswaController::class, 'accVerifikasi'])->name('gugusta.mahasiswa.acc');
    Route::post('/mahasiswa/{id}/tolak-verifikasi', [MahasiswaController::class, 'tolakVerifikasi'])->name('gugusta.mahasiswa.tolak');

    // Data Dosen
    Route::get('/dosen', [DosenController::class, 'index'])->name('dosen.index');
    Route::post('/dosen', [DosenController::class, 'store'])->name('dosen.store');
    Route::put('/dosen/{id}', [DosenController::class, 'update'])->name('dosen.update');
    Route::delete('/dosen/{id}', [DosenController::class, 'destroy'])->name('dosen.destroy');

    // Ploting Dosen Pembimbing
    Route::get('/ploting', [PlotingController::class, 'index'])->name('gugusta.ploting');
    Route::post('/ploting', [PlotingController::class, 'store']);
    Route::put('/ploting/{id}', [PlotingController::class, 'update']);
    Route::delete('/ploting/{id}', [PlotingController::class, 'destroy']);

    // Arsip Judul
    Route::get('/arsip-judul', [ArsipJudulController::class, 'index'])->name('arsip.index');
    Route::delete('/arsip-judul/delete-all', [ArsipJudulController::class, 'deleteAll'])->name('arsip.delete-all');
    Route::delete('/arsip-judul/{id}', [ArsipJudulController::class, 'destroy'])->name('arsip.destroy');
    Route::post('/arsip-judul/import', [ArsipJudulController::class, 'import'])->name('arsip.import');
});


// ==========================================
// 5. ROUTES KOORPRODI (Khusus Pemilik Hak Akses Koorprodi)
// ==========================================
Route::middleware(['auth', CekHakAksesDosen::class . ':koorprodi'])->prefix('koorprodi')->name('koorprodi.')->group(function () {

    Route::get('/dashboard', [KoorprodiDashboardController::class, 'index'])->name('dashboard');
    Route::get('/rekapitulasi', [KoorprodiDashboardController::class, 'rekapitulasi'])->name('rekapitulasi');
    Route::get('/rekapitulasi/export', [KoorprodiDashboardController::class, 'exportRekapitulasi'])->name('rekapitulasi.export');
    Route::get('/arsip', [ArsipController::class, 'index'])->name('arsip');
});
