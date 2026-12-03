<?php

namespace App\Http\Controllers\GugusTA;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class DosenController extends Controller
{
    private array $daftarPeran = [
        'Dosen Pembimbing',
        'Dosen Pembimbing & Koorprodi',
        'Dosen Pembimbing & Gugus TA',
    ];

    // Normalisasi nilai lama (misal 'Sistem Informasi') menjadi 'Dosen Pembimbing'
    private function normalizePeran(?string $value): string
    {
        return in_array($value, $this->daftarPeran, true) ? $value : 'Dosen Pembimbing';
    }

    // Jika ada dosen baru yang ditunjuk jadi Koorprodi, turunkan Koorprodi sebelumnya ke Dosen Pembimbing biasa
    private function syncKoorprodiTunggal(string $peranBaru, ?int $excludeId = null): void
    {
        if ($peranBaru === 'Dosen Pembimbing & Koorprodi') {
            $query = User::where('role', 'dosen')
                ->where('keahlian', 'Dosen Pembimbing & Koorprodi');

            if ($excludeId !== null) {
                $query->where('id', '!=', $excludeId);
            }

            $query->update(['keahlian' => 'Dosen Pembimbing']);
        }
    }

    // Tampilkan Halaman Daftar Dosen
    public function index(Request $request)
    {
        $query = User::where('role', 'dosen');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('nip', 'like', "%{$search}%")
                    ->orWhere('keahlian', 'like', "%{$search}%");
            });
        }

        $dosens = $query->latest()->get()->map(function ($dosen) {
            $dosen->peran_akses = $this->normalizePeran($dosen->keahlian);
            return $dosen;
        });

        if (view()->exists('gugusta.dosen.index')) {
            return view('gugusta.dosen.index', compact('dosens'));
        }

        return view('gugus-ta.dosen.index', compact('dosens'));
    }

    // Simpan Data Dosen Baru
    public function store(Request $request)
    {
        $request->validate([
            'nip'      => 'required|numeric|digits_between:1,18|unique:users,nip',
            'name'     => 'required|string|max:255',
            'keahlian' => 'required|in:' . implode(',', $this->daftarPeran),
        ], [
            'nip.required'       => 'NIP Dosen wajib diisi!',
            'nip.numeric'        => 'NIP Dosen harus berupa angka!',
            'nip.digits_between' => 'NIP Dosen maksimal 18 digit angka!',
            'nip.unique'         => 'NIP sudah terdaftar di sistem!',
            'name.required'      => 'Nama Dosen wajib diisi!',
            'keahlian.required'  => 'Peran & Hak Akses wajib dipilih!',
            'keahlian.in'        => 'Pilihan Peran & Hak Akses tidak valid!',
        ]);

        $this->syncKoorprodiTunggal($request->keahlian);

        $cleanName = preg_replace('/[^a-zA-Z]/', '', $request->name);
        $emailDefault = strtolower($cleanName) . '@politala.ac.id';

        User::create([
            'nip'      => $request->nip,
            'nama'     => $request->name,
            'keahlian' => $request->keahlian,
            'email'    => $request->email ?? $emailDefault,
            'role'     => 'dosen',
            'password' => bcrypt('password123'),
        ]);

        return redirect()->back()->with('success', 'Data Dosen & Hak Akses berhasil disimpan!');
    }

    // Update Data Dosen & Hak Akses
    public function update(Request $request, $id)
    {
        $request->validate([
            'nip'      => 'required|numeric|digits_between:1,18|unique:users,nip,' . $id,
            'name'     => 'required|string|max:255',
            'keahlian' => 'required|in:' . implode(',', $this->daftarPeran),
        ], [
            'nip.required'       => 'NIP Dosen wajib diisi!',
            'nip.numeric'        => 'NIP Dosen harus berupa angka!',
            'nip.digits_between' => 'NIP Dosen maksimal 18 digit angka!',
            'nip.unique'         => 'NIP sudah terdaftar di sistem!',
            'name.required'      => 'Nama Dosen wajib diisi!',
            'keahlian.required'  => 'Peran & Hak Akses wajib dipilih!',
            'keahlian.in'        => 'Pilihan Peran & Hak Akses tidak valid!',
        ]);

        $dosen = User::findOrFail($id);

        // Cegah penurunan hak akses Gugus TA jika ini satu-satunya akun Gugus TA
        if ($dosen->keahlian === 'Dosen Pembimbing & Gugus TA' && $request->keahlian !== 'Dosen Pembimbing & Gugus TA') {
            $sisaGugusTa = User::where('role', 'dosen')
                ->where('keahlian', 'Dosen Pembimbing & Gugus TA')
                ->where('id', '!=', $dosen->id)
                ->count();

            if ($sisaGugusTa === 0) {
                return redirect()->back()->with('error', 'Gagal! Minimal harus ada 1 dosen dengan hak akses Gugus TA agar sistem tidak terkunci.');
            }
        }

        $this->syncKoorprodiTunggal($request->keahlian, (int)$id);

        $dosen->update([
            'nip'      => $request->nip,
            'nama'     => $request->name,
            'keahlian' => $request->keahlian,
        ]);

        return redirect()->back()->with('success', 'Data Dosen & Peran Hak Akses berhasil diperbarui!');
    }

    // Hapus Data Dosen
    public function destroy($id)
    {
        $dosen = User::findOrFail($id);

        if ($dosen->keahlian === 'Dosen Pembimbing & Gugus TA') {
            $sisaGugusTa = User::where('role', 'dosen')
                ->where('keahlian', 'Dosen Pembimbing & Gugus TA')
                ->where('id', '!=', $dosen->id)
                ->count();

            if ($sisaGugusTa === 0) {
                return redirect()->back()->with('error', 'Gagal menghapus! Minimal harus tersisa 1 dosen sebagai Admin Gugus TA.');
            }
        }

        $dosen->delete();

        return redirect()->back()->with('success', 'Data Dosen berhasil dihapus!');
    }
}
