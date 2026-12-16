<?php

namespace App\Http\Controllers\Koorprodi;

use App\Http\Controllers\Controller;
use App\Models\ArsipJudul;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Statistik Dasar Mahasiswa & Dosen
        $totalMahasiswa = DB::table('users')->where('role', 'mahasiswa')->count();
        $dosenRaw = DB::table('users')->whereIn('role', ['dosen', 'dospem'])->get();
        $totalDosen = $dosenRaw->count();

        // Hitung jumlah bimbingan aktif per dosen dari tabel plotings
        $bimbinganPerDosen = collect();
        $totalTerploting = 0;

        if (Schema::hasTable('plotings')) {
            $bimbinganPerDosen = DB::table('plotings')
                ->select('dospem_id', DB::raw('count(*) as total'))
                ->whereNotNull('dospem_id')
                ->groupBy('dospem_id')
                ->pluck('total', 'dospem_id');

            $totalTerploting = $bimbinganPerDosen->sum();
        }

        // Rata-rata beban riil (2 desimal agar 1/23 terbaca 0.04, bukan 0)
        $avgBeban = $totalDosen > 0 ? round($totalTerploting / $totalDosen, 2) : 0;

        // 2. Tren Topik & Topik Paling Diminati
        $topikStats = collect();

        if (Schema::hasTable('pengajuan_topiks') && Schema::hasColumn('pengajuan_topiks', 'nama_topik')) {
            $topikStats = DB::table('pengajuan_topiks')
                ->select('nama_topik as topik', DB::raw('count(*) as total'))
                ->whereNotNull('nama_topik')
                ->where('nama_topik', '!=', '')
                ->groupBy('nama_topik')
                ->orderByDesc('total')
                ->get();
        }

        if ($topikStats->isEmpty() && Schema::hasColumn('arsip_juduls', 'topik')) {
            $topikStats = ArsipJudul::select('topik', DB::raw('count(*) as total'))
                ->whereNotNull('topik')
                ->where('topik', '!=', '')
                ->groupBy('topik')
                ->orderByDesc('total')
                ->get();
        }

        $topikTerbanyak = $topikStats->first()->topik ?? 'Belum Ada Data';

        $chartTopikLabels = $topikStats->pluck('topik')->toArray();
        $chartTopikData = $topikStats->pluck('total')->toArray();

        if (empty($chartTopikLabels)) {
            $chartTopikLabels = ['Sistem Informasi', 'IoT', 'Pengembangan Game', 'VR/AR', 'Data Mining / SPK'];
            $chartTopikData = [0, 0, 0, 0, 0];
        }

        // 3. Susun Data Dosen + Peran & Hak Akses, Proporsi Beban & Total Bimbingan
        $kuotaMaksimal = 10;
        $dosenList = $dosenRaw->map(function ($dosen) use ($bimbinganPerDosen, $kuotaMaksimal, $totalTerploting) {
            $jumlahBimbingan = $bimbinganPerDosen[$dosen->id] ?? 0;
            $kapasitas = $dosen->kuota ?? $kuotaMaksimal;
            $sisa = max(0, $kapasitas - $jumlahBimbingan);
            $persenSisa = $kapasitas > 0 ? round(($sisa / $kapasitas) * 100) : 0;

            $persenProporsi = $totalTerploting > 0
                ? round(($jumlahBimbingan / $totalTerploting) * 100, 1)
                : 0;

            // Sinkronkan Peran & Hak Akses sesuai master Data Dosen Gugus TA
            $rawPeran = trim((string) ($dosen->keahlian ?? ''));
            if (in_array($rawPeran, ['Dosen Pembimbing & Koorprodi', 'Dosen Pembimbing & Gugus TA', 'Dosen Pembimbing'])) {
                $peranLabel = $rawPeran;
            } elseif ($dosen->role === 'koorprodi') {
                $peranLabel = 'Dosen Pembimbing & Koorprodi';
            } elseif (in_array($dosen->role, ['admin', 'gugus_ta'])) {
                $peranLabel = 'Dosen Pembimbing & Gugus TA';
            } else {
                $peranLabel = 'Dosen Pembimbing';
            }

            $dosen->peran_label = $peranLabel;
            $dosen->total_bimbingan = $jumlahBimbingan;
            $dosen->kapasitas_maks = $kapasitas;
            $dosen->sisa_kuota_angka = $sisa;
            $dosen->persen_sisa = $persenSisa;
            $dosen->sisa_kuota = "{$sisa} slot ({$persenSisa}%)";
            $dosen->persen_proporsi = $persenProporsi;
            $dosen->persen_bar = min(100, $persenProporsi);

            return $dosen;
        })->sortByDesc('total_bimbingan')->values();

        $chartDosenLabels = $dosenList->map(fn($d) => $d->nama ?? $d->name ?? 'Dosen')->toArray();
        $chartDosenData = $dosenList->map(fn($d) => $d->total_bimbingan)->toArray();

        return view('koorprodi.dashboard', compact(
            'totalMahasiswa',
            'totalDosen',
            'totalTerploting',
            'avgBeban',
            'topikTerbanyak',
            'dosenList',
            'chartTopikLabels',
            'chartTopikData',
            'chartDosenLabels',
            'chartDosenData'
        ));
    }

    private function buildRekapQuery(Request $request)
    {
        $search = trim((string) $request->input('search'));
        $statusFilter = $request->input('status');
        $topikFilter = $request->input('topik');
        $tahunFilter = $request->input('tahun');
        $sort = $request->input('sort', 'terbaru');

        $query = DB::table('pengajuan_juduls as pj')
            ->join('users as mhs', 'pj.user_id', '=', 'mhs.id')
            ->leftJoin('pengajuan_topiks as pt', 'mhs.id', '=', 'pt.user_id')
            ->leftJoin('plotings as pl', 'mhs.id', '=', 'pl.mahasiswa_id')
            ->leftJoin('users as dsn', 'pl.dospem_id', '=', 'dsn.id')
            ->where('mhs.role', 'mahasiswa')
            ->select(
                'mhs.id as mahasiswa_id',
                'mhs.nama as nama_mahasiswa',
                'mhs.nim',
                'pt.kode_topik',
                'pt.nama_topik',
                'pt.nilai_v',
                'dsn.nama as nama_dospem',
                'dsn.nip as nip_dospem',
                'pj.judul_ta',
                'pj.status as status_judul',
                'pj.created_at as tanggal_pengajuan',
                'pj.updated_at as tanggal_update'
            );

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('mhs.nama', 'like', "%{$search}%")
                    ->orWhere('mhs.nim', 'like', "%{$search}%")
                    ->orWhere('pj.judul_ta', 'like', "%{$search}%")
                    ->orWhere('dsn.nama', 'like', "%{$search}%");
            });
        }

        if (!empty($topikFilter)) {
            $query->where('pt.nama_topik', $topikFilter);
        }

        if (!empty($tahunFilter)) {
            $query->whereYear('pj.created_at', $tahunFilter);
        }

        if (!empty($statusFilter)) {
            match ($statusFilter) {
                'review' => $query->whereIn('pj.status', [
                    'Menunggu Dospem',
                    'Sedang Diperiksa Dospem',
                    'Disetujui Dospem',
                ]),
                'revisi' => $query->whereIn('pj.status', [
                    'Revisi',
                    'Ditolak',
                    'Ditolak Dospem',
                    'Ditolak Gugus TA',
                ]),
                'sah' => $query->whereIn('pj.status', ['ACC Final', 'Disetujui']),
                default => null,
            };
        }

        return match ($sort) {
            'nim_asc'   => $query->orderBy('mhs.nim', 'asc'),
            'nim_desc'  => $query->orderBy('mhs.nim', 'desc'),
            'nama_asc'  => $query->orderBy('mhs.nama', 'asc'),
            'nama_desc' => $query->orderBy('mhs.nama', 'desc'),
            default     => $query->orderByDesc('pj.updated_at'),
        };
    }

    public function rekapitulasi(Request $request)
    {
        $rekapList = $this->buildRekapQuery($request)->get()->map(function ($row) {
            if (in_array($row->status_judul, ['ACC Final', 'Disetujui'])) {
                $row->status_progres = 'Sah / ACC Final';
                $row->badge_color = 'bg-emerald-50 text-emerald-700 border-emerald-200';
            } elseif (in_array($row->status_judul, ['Revisi', 'Ditolak', 'Ditolak Dospem', 'Ditolak Gugus TA'])) {
                $row->status_progres = 'Revisi / Ditolak';
                $row->badge_color = 'bg-rose-50 text-rose-700 border-rose-200';
            } else {
                $row->status_progres = 'Menunggu Review';
                $row->badge_color = 'bg-amber-50 text-amber-700 border-amber-200';
            }

            $row->tgl_pengajuan_fmt = $row->tanggal_pengajuan
                ? Carbon::parse($row->tanggal_pengajuan)->timezone('Asia/Makassar')->locale('id')->translatedFormat('d M Y')
                : null;

            $row->tgl_status_fmt = $row->tanggal_update
                ? Carbon::parse($row->tanggal_update)->timezone('Asia/Makassar')->locale('id')->translatedFormat('d M Y')
                : null;

            return $row;
        });

        $listTopik = DB::table('bank_topiks')->orderBy('kode_topik')->pluck('nama_topik');
        $listTahun = DB::table('pengajuan_juduls')
            ->selectRaw('YEAR(created_at) as tahun')
            ->whereNotNull('created_at')
            ->distinct()
            ->orderByDesc('tahun')
            ->pluck('tahun');

        if ($listTahun->isEmpty()) {
            $listTahun = collect([date('Y')]);
        }

        return view('koorprodi.rekapitulasi', compact('rekapList', 'listTopik', 'listTahun'));
    }

    public function exportRekapitulasi(Request $request)
    {
        $data = $this->buildRekapQuery($request)->get();
        $filename = 'Laporan_Rekapitulasi_TA_Politala_' . date('Y-m-d_His') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($data) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($file, [
                'No',
                'NIM',
                'Nama Mahasiswa',
                'Kode Topik',
                'Bidang Topik',
                'Skor SPK (V)',
                'Dosen Pembimbing',
                'NIP Dosen',
                'Judul Tugas Akhir',
                'Tanggal Pengajuan Judul',
                'Status Validasi',
                'Tanggal Pembaruan Status',
            ], ';');

            foreach ($data as $index => $row) {
                $statusText = $row->status_judul
                    ?? ($row->nama_dospem ? 'Belum Ajukan Judul' : ($row->nama_topik ? 'Menunggu Plotting' : 'Belum Pilih Topik'));

                $tglAjukan = $row->tanggal_pengajuan
                    ? Carbon::parse($row->tanggal_pengajuan)->format('d/m/Y H:i')
                    : '-';

                $tglStatus = $row->tanggal_update
                    ? Carbon::parse($row->tanggal_update)->format('d/m/Y H:i')
                    : ($row->tanggal_ploting
                        ? Carbon::parse($row->tanggal_ploting)->format('d/m/Y H:i')
                        : ($row->tanggal_topik ? Carbon::parse($row->tanggal_topik)->format('d/m/Y H:i') : '-'));

                fputcsv($file, [
                    $index + 1,
                    $row->nim ?? '-',
                    $row->nama_mahasiswa ?? '-',
                    $row->kode_topik ?? '-',
                    $row->nama_topik ?? 'Belum Memilih',
                    $row->nilai_v ?? '-',
                    $row->nama_dospem ?? 'Belum Diploting',
                    $row->nip_dospem ?? '-',
                    $row->judul_ta ?? 'Belum Mengajukan Judul',
                    $tglAjukan,
                    $statusText,
                    $tglStatus,
                ], ';');
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
