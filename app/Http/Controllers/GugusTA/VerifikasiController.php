<?php

namespace App\Http\Controllers\GugusTA;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class VerifikasiController extends Controller
{
    public function index(Request $request)
    {
        $statusValid = [
            'Disetujui Dospem',
            'Menunggu Verifikasi Gugus TA',
            'ACC Final',
            'Disetujui',
            'Disetujui Gugus TA',
            'Ditolak',
            'Ditolak Gugus TA',
        ];

        $allValid = DB::table('pengajuan_juduls')
            ->join('users', 'pengajuan_juduls.user_id', '=', 'users.id')
            ->whereIn('pengajuan_juduls.status', $statusValid)
            ->select('pengajuan_juduls.*')
            ->get();

        $totalPengajuan = $allValid->count();
        $menungguReview = $allValid->whereIn('status', ['Disetujui Dospem', 'Menunggu Verifikasi Gugus TA'])->count();
        $telahDisetujui = $allValid->whereIn('status', ['ACC Final', 'Disetujui', 'Disetujui Gugus TA'])->count();
        $telahDitolak   = $allValid->whereIn('status', ['Ditolak', 'Ditolak Gugus TA'])->count();

        // Kumpulkan semua tag integrasi unik dari pengajuan yang valid untuk dropdown filter
        $listIntegrasi = $allValid->pluck('integrasi_sistem')
            ->filter()
            ->flatMap(function ($tags) {
                return array_map('trim', explode(',', $tags));
            })
            ->filter()
            ->unique()
            ->sort()
            ->values();

        // Query utama pengajuan judul
        $query = DB::table('pengajuan_juduls')
            ->join('users', 'pengajuan_juduls.user_id', '=', 'users.id')
            ->whereIn('pengajuan_juduls.status', $statusValid)
            ->select(
                'pengajuan_juduls.*',
                'pengajuan_juduls.judul_ta as judul',
                'users.nama as nama_mahasiswa',
                'users.nim as nim_mahasiswa'
            );

        // Filter pencarian nama, NIM, judul, atau tag integrasi
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('pengajuan_juduls.judul_ta', 'like', "%{$search}%")
                    ->orWhere('users.nama', 'like', "%{$search}%")
                    ->orWhere('users.nim', 'like', "%{$search}%")
                    ->orWhere('pengajuan_juduls.integrasi_sistem', 'like', "%{$search}%");
            });
        }

        // Filter khusus berdasarkan tag integrasi yang dipilih
        if ($request->filled('integrasi')) {
            $integrasi = $request->integrasi;
            $query->where('pengajuan_juduls.integrasi_sistem', 'like', "%{$integrasi}%");
        }

        // Filter status
        if ($request->filled('status')) {
            if ($request->status === 'Menunggu') {
                $query->whereIn('pengajuan_juduls.status', ['Disetujui Dospem', 'Menunggu Verifikasi Gugus TA']);
            } elseif ($request->status === 'Disetujui') {
                $query->whereIn('pengajuan_juduls.status', ['ACC Final', 'Disetujui', 'Disetujui Gugus TA']);
            } elseif ($request->status === 'Ditolak') {
                $query->whereIn('pengajuan_juduls.status', ['Ditolak', 'Ditolak Gugus TA']);
            }
        }

        $proposals = $query->orderByDesc('pengajuan_juduls.updated_at')->get();

        return view('gugusta.verifikasi', compact(
            'proposals',
            'totalPengajuan',
            'menungguReview',
            'telahDisetujui',
            'telahDitolak',
            'listIntegrasi'
        ));
    }
    public function prosesVerifikasi(Request $request, $id)
    {
        $request->validate([
            'aksi'            => 'required|in:setujui,tolak',
            'catatan_gugusta' => 'nullable|string|max:500',
        ]);

        $pengajuan = DB::table('pengajuan_juduls')
            ->join('users', 'pengajuan_juduls.user_id', '=', 'users.id')
            ->where('pengajuan_juduls.id', $id)
            ->select('pengajuan_juduls.*', 'users.nama as nama_mahasiswa', 'users.nim as nim_mahasiswa')
            ->first();

        if (!$pengajuan) {
            return redirect()->route('gugusta.verifikasi')
                ->with('error', 'Data pengajuan judul tidak ditemukan.');
        }

        if ($request->aksi === 'setujui') {
            $updateData = [
                'status'     => 'Disetujui',
                'updated_at' => now(),
            ];
            if (Schema::hasColumn('pengajuan_juduls', 'catatan_gugusta')) {
                $updateData['catatan_gugusta'] = $request->catatan_gugusta ?: 'Judul lolos verifikasi dan resmi disetujui Gugus TA.';
            } elseif (Schema::hasColumn('pengajuan_juduls', 'catatan_gugus_ta')) {
                $updateData['catatan_gugus_ta'] = $request->catatan_gugusta ?: 'Judul lolos verifikasi dan resmi disetujui Gugus TA.';
            }

            DB::table('pengajuan_juduls')->where('id', $id)->update($updateData);

            // Masukkan otomatis ke arsip_juduls jika belum ada
            if (!DB::table('arsip_juduls')->where('judul', $pengajuan->judul_ta)->exists()) {
                $arsipData = [
                    'judul'      => $pengajuan->judul_ta,
                    'nim'        => $pengajuan->nim_mahasiswa ?? '-',
                    'tahun'      => date('Y'),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                if (Schema::hasColumn('arsip_juduls', 'nama')) {
                    $arsipData['nama'] = $pengajuan->nama_mahasiswa;
                } elseif (Schema::hasColumn('arsip_juduls', 'penulis')) {
                    $arsipData['penulis'] = $pengajuan->nama_mahasiswa;
                }
                if (Schema::hasColumn('arsip_juduls', 'topik')) {
                    $arsipData['topik'] = $pengajuan->nama_topik ?? 'Umum';
                }

                DB::table('arsip_juduls')->insert($arsipData);
            }

            return redirect()->route('gugusta.verifikasi')
                ->with('success', 'Judul mahasiswa berhasil di-ACC Gugus TA dan otomatis masuk ke Arsip Judul!');
        }

        $rejectData = [
            'status'     => 'Ditolak Gugus TA',
            'updated_at' => now(),
        ];
        if (Schema::hasColumn('pengajuan_juduls', 'catatan_gugusta')) {
            $rejectData['catatan_gugusta'] = $request->catatan_gugusta ?: 'Pengajuan judul ditolak Gugus TA. Silakan ajukan judul/studi kasus baru.';
        } elseif (Schema::hasColumn('pengajuan_juduls', 'catatan_gugus_ta')) {
            $rejectData['catatan_gugus_ta'] = $request->catatan_gugusta ?: 'Pengajuan judul ditolak Gugus TA. Silakan ajukan judul/studi kasus baru.';
        }

        DB::table('pengajuan_juduls')->where('id', $id)->update($rejectData);

        return redirect()->route('gugusta.verifikasi')
            ->with('success', 'Pengajuan judul ditolak/dikembalikan ke mahasiswa dengan catatan revisi.');
    }
}
