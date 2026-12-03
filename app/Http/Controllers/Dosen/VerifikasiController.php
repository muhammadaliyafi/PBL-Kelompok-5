<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\PengajuanJudul;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class VerifikasiController extends Controller
{
    public function index()
    {
        $dospemId = Auth::id();

        // Fallback untuk mode testing tanpa login dosen
        if (!$dospemId || (Auth::user()->role ?? '') !== 'dospem') {
            $dospemId = DB::table('plotings')->value('dospem_id') ?? 0;
        }

        // 1. Ambil list ID mahasiswa yang di-ploting ke Dosen ini
        $mahasiswaIds = DB::table('plotings')
            ->where('dospem_id', $dospemId)
            ->pluck('mahasiswa_id');

        // 2. Join langsung pengajuan_juduls dengan users (pakai koneksi default)
        $proposals = DB::table('pengajuan_juduls')
            ->join('users', 'pengajuan_juduls.user_id', '=', 'users.id')
            ->whereIn('pengajuan_juduls.user_id', $mahasiswaIds)
            ->select(
                'pengajuan_juduls.*',
                'users.nama as user_nama',
                'users.nim as user_nim'
            )
            ->orderByDesc('pengajuan_juduls.created_at')
            ->get();

        return view('pages.validasi', compact('proposals'));
    }

    // Kunci sementara & tandai sedang diperiksa Dospem
    public function periksa($id)
    {
        $proposal = DB::table('pengajuan_juduls')->where('id', $id)->first();

        if ($proposal && in_array($proposal->status, ['Menunggu Dospem', 'Menunggu Verifikasi'])) {
            DB::table('pengajuan_juduls')
                ->where('id', $id)
                ->update([
                    'status'     => 'Sedang Diperiksa Dospem',
                    'updated_at' => now(),
                ]);
        }

        return redirect()->route('dosen.validasi', ['review_id' => $id])
            ->with('success', 'Pengajuan judul telah dikunci sementara dan masuk mode pemeriksaan.');
    }

    // Simpan Keputusan Dosen (ACC / Revisi / Ditolak)
    public function keputusan(Request $request, $id)
    {
        $request->validate([
            'status'  => 'required|string',
            'catatan' => 'nullable|string|max:500',
        ]);

        $statusInput = $request->input('status');
        $catatan     = $request->input('catatan');

        if (in_array($statusInput, ['Revisi', 'Ditolak']) && empty(trim($catatan))) {
            return redirect()->back()->with('error', 'Catatan wajib diisi untuk keputusan Revisi atau Ditolak.');
        }

        $statusDb = $statusInput;
        if ($statusInput === 'Disetujui (ACC)') {
            $statusDb = 'Disetujui Dospem';
        } elseif ($statusInput === 'Ditolak') {
            $statusDb = 'Ditolak Dospem';
        }

        $updateData = [
            'status'     => $statusDb,
            'updated_at' => now(),
        ];

        if (Schema::hasColumn('pengajuan_juduls', 'catatan')) {
            $updateData['catatan'] = $catatan;
        } elseif (Schema::hasColumn('pengajuan_juduls', 'catatan_dospem')) {
            $updateData['catatan_dospem'] = $catatan;
        }

        DB::table('pengajuan_juduls')
            ->where('id', $id)
            ->update($updateData);

        return redirect()->route('dosen.validasi')
            ->with('success', 'Keputusan verifikasi berhasil disimpan ke database!');
    }

    // ACC / Setujui Judul Mahasiswa
    public function acc($id)
    {
        $proposal = PengajuanJudul::findOrFail($id);
        $proposal->update([
            'status' => 'Disetujui Dospem',
        ]);

        return redirect()->back()->with('success', 'Judul mahasiswa berhasil disetujui!');
    }

    // Tolak Judul Mahasiswa
    public function tolak(Request $request, $id)
    {
        $request->validate([
            'catatan' => 'required|string',
        ]);

        $proposal = PengajuanJudul::findOrFail($id);
        $proposal->update([
            'status'  => 'Ditolak Dospem',
            'catatan' => $request->catatan,
        ]);

        return redirect()->back()->with('success', 'Judul ditolak dan diteruskan ke Gugus TA untuk verifikasi proposal.');
    }
}
