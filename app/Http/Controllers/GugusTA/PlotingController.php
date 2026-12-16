<?php

namespace App\Http\Controllers\GugusTA;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Ploting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PlotingController extends Controller
{
    public function index(Request $request)
    {
        $sudahDiplotingIds = Ploting::pluck('mahasiswa_id');

        // Dropdown: hanya mahasiswa yang SUDAH mengajukan topik & BELUM diploting
        $mahasiswas = User::where('role', 'mahasiswa')
            ->whereHas('pengajuanTopik')
            ->whereNotIn('id', $sudahDiplotingIds)
            ->with('pengajuanTopik')
            ->get();

        $dosens = User::where('role', 'dosen')->get();

        // Statistik keseluruhan (tetap menghitung data riil termasuk yang sudah ACC Final)
        $totalSudahDiploting = $sudahDiplotingIds->unique()->count();
        $totalBelumDiploting = $mahasiswas->count();
        $totalDospemTerlibat = Ploting::whereNotNull('dospem_id')->distinct('dospem_id')->count('dospem_id');

        // Daftar tampil di tabel: hanya ploting aktif yang judulnya BELUM ACC Final / Disetujui Gugus TA
        $sudahSahUserIds = DB::table('pengajuan_juduls')
            ->whereIn('status', ['ACC Final', 'Disetujui', 'Disetujui Gugus TA'])
            ->pluck('user_id');

        $query = Ploting::with(['mahasiswa.pengajuanTopik', 'dospem'])
            ->whereNotIn('mahasiswa_id', $sudahSahUserIds);

        // Fitur Cari
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('mahasiswa', function ($sub) use ($search) {
                    $sub->where('nama', 'like', "%{$search}%")
                        ->orWhere('nim', 'like', "%{$search}%");
                })->orWhereHas('dospem', function ($sub) use ($search) {
                    $sub->where('nama', 'like', "%{$search}%")
                        ->orWhere('nip', 'like', "%{$search}%");
                });
            });
        }

        $plotings = $query->latest()->get();

        $viewData = compact(
            'mahasiswas',
            'dosens',
            'plotings',
            'totalSudahDiploting',
            'totalBelumDiploting',
            'totalDospemTerlibat'
        );

        if (view()->exists('gugusta.ploting.index')) {
            return view('gugusta.ploting.index', $viewData);
        }

        return view('gugusta.ploting', $viewData);
    }

    public function store(Request $request)
    {
        $request->validate([
            'mahasiswa_id' => 'required|exists:users,id',
            'dospem_id'    => 'required|exists:users,id',
        ], [
            'mahasiswa_id.required' => 'Silakan pilih mahasiswa!',
            'dospem_id.required'    => 'Silakan pilih dosen pembimbing!',
        ]);

        // Cek apakah mahasiswa ini sudah di-ploting sebelumnya
        $exists = Ploting::where('mahasiswa_id', $request->mahasiswa_id)->first();
        if ($exists) {
            return redirect()->back()->with('error', 'Mahasiswa ini sudah memiliki ploting Dospem!');
        }

        Ploting::create([
            'mahasiswa_id' => $request->mahasiswa_id,
            'dospem_id'    => $request->dospem_id,
            'status'       => 'Menunggu',
        ]);

        return redirect()->back()->with('success', 'Ploting Dospem berhasil disimpan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'dospem_id' => 'required|exists:users,id',
            'status'    => 'required|in:Menunggu,Disetujui,Ditolak',
        ]);

        $ploting = Ploting::findOrFail($id);
        $ploting->update([
            'dospem_id' => $request->dospem_id,
            'status'    => $request->status,
        ]);

        return redirect()->back()->with('success', 'Data ploting berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $ploting = Ploting::findOrFail($id);

        // Bersihkan pengajuan judul yang belum ACC Final agar kunci topik mahasiswa terbuka kembali
        DB::table('pengajuan_juduls')
            ->where('user_id', $ploting->mahasiswa_id)
            ->whereNotIn('status', ['Disetujui', 'ACC Final', 'Disetujui Gugus TA'])
            ->delete();

        // Hapus data ploting
        $ploting->delete();

        return redirect()->back()->with('success', 'Data ploting berhasil dihapus dan kunci topik mahasiswa telah dibuka kembali!');
    }
}
