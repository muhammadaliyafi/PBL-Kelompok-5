<?php

namespace App\Http\Controllers\GugusTA;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GugusAhpController extends Controller
{
    public function index(Request $request)
    {
        $ahp = DB::table('bobot_ahp')->first();

        // Ambil daftar mahasiswa yang sudah memiliki data nilai prasyarat atau pengajuan topik
        $mahasiswaList = DB::table('users')
            ->leftJoin('pengajuan_topiks', 'users.id', '=', 'pengajuan_topiks.user_id')
            ->whereIn('users.id', function ($q) {
                $q->select('user_id')->from('nilai_prasyarats')
                    ->union(DB::table('pengajuan_topiks')->select('user_id'));
            })
            ->select(
                'users.id',
                'users.nama',
                'users.nim',
                'pengajuan_topiks.kode_topik as topik_dipilih',
                'pengajuan_topiks.nilai_v as skor_tersimpan'
            )
            ->orderBy('users.nama')
            ->get()
            ->map(function ($mhs) {
                $avgPerTopik = DB::table('nilai_prasyarats')
                    ->where('user_id', $mhs->id)
                    ->select('kode_topik', DB::raw('AVG(nilai) as rata_nilai'))
                    ->groupBy('kode_topik')
                    ->pluck('rata_nilai', 'kode_topik');

                $mhs->nilai_topik = [
                    'A1' => round($avgPerTopik['A1'] ?? 75, 1),
                    'A2' => round($avgPerTopik['A2'] ?? 75, 1),
                    'A3' => round($avgPerTopik['A3'] ?? 75, 1),
                    'A4' => round($avgPerTopik['A4'] ?? 75, 1),
                    'A5' => round($avgPerTopik['A5'] ?? 75, 1),
                ];

                return $mhs;
            });

        $selectedMhsId = $request->query('mahasiswa_id', 'simulasi');

        return view('gugusta.pengaturan_ahp', compact('ahp', 'mahasiswaList', 'selectedMhsId'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'matriks_json'      => 'required|json',
            'bobot_minat'       => 'required|numeric|min:0|max:1',
            'bobot_nilai'       => 'required|numeric|min:0|max:1',
            'bobot_biaya'       => 'required|numeric|min:0|max:1',
            'consistency_ratio' => 'required|numeric',
        ]);

        if (floatval($request->consistency_ratio) >= 0.1) {
            return redirect()->back()->with('error', 'Perbandingan matriks tidak konsisten (CR >= 0.1). Silakan sesuaikan skala perbandingan!');
        }

        DB::table('bobot_ahp')->updateOrInsert(
            ['id' => 1],
            [
                'matriks_json'      => $request->matriks_json,
                'bobot_minat'       => $request->bobot_minat,
                'bobot_nilai'       => $request->bobot_nilai,
                'bobot_biaya'       => $request->bobot_biaya,
                'consistency_ratio' => $request->consistency_ratio,
                'updated_at'        => now(),
            ]
        );

        return redirect()->back()->with('success', 'Bobot kriteria AHP berhasil diperbarui dan diterapkan ke perhitungan SAW Mahasiswa!');
    }
}
