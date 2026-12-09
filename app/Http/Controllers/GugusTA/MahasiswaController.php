<?php

namespace App\Http\Controllers\GugusTA;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class MahasiswaController extends Controller
{
    public function index(Request $request)
    {
        // 1. Ambil daftar mahasiswa baru yang lolos filter NIM dan menunggu ACC Gugus TA
        $mahasiswaPending = User::where('role', 'mahasiswa')
            ->where('status_verifikasi', 'pending')
            ->latest()
            ->get();

        // 2. Daftar mahasiswa resmi (yang sudah approved atau ditolak)
        $query = User::where('role', 'mahasiswa')
            ->where('status_verifikasi', '!=', 'pending');

        // Filter Pencarian (Berdasarkan Nama atau NIM)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('nim', 'like', "%{$search}%");
            });
        }

        // Filter Tahun Angkatan
        if ($request->filled('angkatan')) {
            $query->where('angkatan', $request->angkatan);
        }

        // Filter Status Aktif
        if ($request->filled('status_aktif')) {
            $query->where('status_aktif', $request->status_aktif);
        }

        // Filter Veteran
        if ($request->filled('veteran')) {
            $query->whereRaw('(YEAR(CURDATE()) - angkatan) >= 3');
        }

        $mahasiswa = $query->get();

        return view('gugusta.mahasiswa.index', compact('mahasiswa', 'mahasiswaPending'));
    }

    // Proses ACC Verifikasi Kelayakan 4 Semester
    public function accVerifikasi($id)
    {
        $mhs = User::where('role', 'mahasiswa')->findOrFail($id);

        // Otomatis isi tahun angkatan dari 2 digit awal NIM jika masih kosong
        $angkatan = $mhs->angkatan;
        if (empty($angkatan) && !empty($mhs->nim) && strlen($mhs->nim) >= 2 && is_numeric(substr($mhs->nim, 0, 2))) {
            $angkatan = '20' . substr($mhs->nim, 0, 2);
        }

        $mhs->update([
            'status_verifikasi'  => 'approved',
            'catatan_verifikasi' => null,
            'angkatan'           => $angkatan,
            'status_aktif'       => $mhs->status_aktif ?? 'Aktif',
        ]);

        return redirect()->back()->with('success', "Akun {$mhs->nama} ({$mhs->nim}) berhasil di-ACC dan resmi masuk ke sistem!");
    }

    // Proses Tolak Verifikasi Kelayakan 4 Semester
    public function tolakVerifikasi(Request $request, $id)
    {
        $request->validate([
            'catatan_verifikasi' => 'required|string|max:255',
        ], [
            'catatan_verifikasi.required' => 'Alasan penolakan wajib diisi agar mahasiswa mengetahui penyebabnya!',
        ]);

        $mhs = User::where('role', 'mahasiswa')->findOrFail($id);

        $mhs->update([
            'status_verifikasi'  => 'rejected',
            'catatan_verifikasi' => $request->catatan_verifikasi,
        ]);

        return redirect()->back()->with('success', "Pengajuan akses {$mhs->nama} ({$mhs->nim}) telah ditolak.");
    }

    public function store(Request $request)
    {
        $request->validate([
            'nim' => 'required|unique:users,nim',
            'nama' => 'required',
            'angkatan' => 'required|numeric|digits:4|min:2015|max:2030',
        ], [
            'nim.required' => 'NIM wajib diisi!',
            'nim.unique' => 'NIM sudah terdaftar di sistem!',
            'nama.required' => 'Nama lengkap wajib diisi!',
            'angkatan.required' => 'Tahun angkatan wajib diisi!',
            'angkatan.numeric' => 'Tahun angkatan harus berupa angka!',
            'angkatan.digits' => 'Tahun angkatan harus 4 digit angka!',
            'angkatan.min' => 'Tahun angkatan minimal tahun 2015!',
            'angkatan.max' => 'Tahun angkatan maksimal tahun 2030!',
        ]);

        User::create([
            'nim' => $request->nim,
            'nama' => $request->nama,
            'email' => $request->nim . '@mhs.politala.ac.id',
            'angkatan' => $request->angkatan,
            'status_aktif' => 'Aktif',
            'status_verifikasi' => 'approved',
            'role' => 'mahasiswa',
            'password' => bcrypt('password'),
        ]);

        return redirect()->back()->with('success', 'Data Mahasiswa berhasil ditambahkan!');
    }

    public function deleteAll()
    {
        User::where('role', 'mahasiswa')->delete();

        return redirect()->back()->with('success', 'Semua data mahasiswa berhasil dibersihkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nim' => 'required|unique:users,nim,' . $id,
            'nama' => 'required',
            'angkatan' => 'required|numeric|digits:4|min:2015|max:2030',
            'status_aktif' => 'required',
        ], [
            'nim.required' => 'NIM wajib diisi!',
            'nim.unique' => 'NIM sudah terdaftar di sistem!',
            'nama.required' => 'Nama lengkap wajib diisi!',
            'angkatan.required' => 'Tahun angkatan wajib diisi!',
            'angkatan.numeric' => 'Tahun angkatan harus berupa angka!',
            'angkatan.digits' => 'Tahun angkatan harus 4 digit angka!',
            'angkatan.min' => 'Tahun angkatan minimal tahun 2015!',
            'angkatan.max' => 'Tahun angkatan maksimal tahun 2030!',
            'status_aktif.required' => 'Status aktif wajib dipilih!',
        ]);

        $mhs = User::findOrFail($id);
        $mhs->update([
            'nim' => $request->nim,
            'nama' => $request->nama,
            'angkatan' => $request->angkatan,
            'status_aktif' => $request->status_aktif,
        ]);

        return redirect('/gugus-ta/mahasiswa')->with('success', 'Data Mahasiswa berhasil diperbarui!');
    }

    public function bulkDelete(Request $request)
    {
        $ids = $request->ids;

        if (!$ids || count($ids) === 0) {
            return redirect()->back()->with('error', 'Pilih minimal satu mahasiswa yang ingin dihapus!');
        }

        User::whereIn('id', $ids)->delete();

        return redirect()->back()->with('success', count($ids) . ' data mahasiswa berhasil dihapus!');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file_excel' => 'required|mimes:csv,txt'
        ]);

        $file = $request->file('file_excel');
        $content = file_get_contents($file->getRealPath());
        $lines = explode(PHP_EOL, $content);

        array_shift($lines);

        foreach ($lines as $line) {
            if (trim($line) === '') continue;

            $delimiter = strpos($line, ';') !== false ? ';' : ',';
            $row = str_getcsv($line, $delimiter);

            $nim = isset($row[1]) ? trim($row[1]) : '';
            $nama = isset($row[2]) ? trim($row[2]) : '';
            $tahunAngkatan = isset($row[3]) ? trim($row[3]) : '';

            if (!empty($nim) && strtolower($nim) !== 'nim') {
                $existingUser = User::where('nim', $nim)->first();

                if ($existingUser) {
                    $existingUser->update([
                        'nama'              => $nama,
                        'angkatan'          => $tahunAngkatan,
                        'status_aktif'      => 'Aktif',
                        'status_verifikasi' => 'approved',
                    ]);
                } else {
                    User::create([
                        'nim'               => $nim,
                        'nama'              => $nama,
                        'email'             => $nim . '@mhs.politala.ac.id',
                        'angkatan'          => $tahunAngkatan,
                        'status_aktif'      => 'Aktif',
                        'status_verifikasi' => 'approved',
                        'role'              => 'mahasiswa',
                        'password'          => Hash::make($nim),
                    ]);
                }
            }
        }

        return redirect()->back()->with('success', 'Data Mahasiswa berhasil di-import dan status otomatis Aktif!');
    }

    public function destroy($id)
    {
        User::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Mahasiswa berhasil dihapus!');
    }
}
