<?php

namespace App\Http\Controllers\GugusTA;

use App\Http\Controllers\Controller;
use App\Models\BankTopik;
use Illuminate\Http\Request;

class BankTopikController extends Controller
{
    private function parseLines(?string $raw): array
    {
        if (!$raw) {
            return [];
        }

        return array_values(array_filter(
            array_map('trim', preg_split('/\r\n|\r|\n/', $raw)),
            fn($line) => $line !== ''
        ));
    }

    public function index()
    {
        $topiks = BankTopik::orderBy('kode_topik', 'asc')->get();
        return view('gugusta.topik', compact('topiks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_topik'       => 'required|string|max:20|unique:bank_topiks,kode_topik',
            'nama_topik'       => 'required|string|max:255',
            'deskripsi'        => 'nullable|string',
            'matkul_prasyarat' => 'required|string',
            'batas_minimum'    => 'required|string',
            'estimasi_biaya'   => 'required|integer|in:1,2,3',
        ], [
            'kode_topik.unique'         => 'Kode topik sudah terdaftar!',
            'matkul_prasyarat.required' => 'Daftar mata kuliah prasyarat wajib diisi!',
            'batas_minimum.required'    => 'Batas minimum topik wajib diisi!',
        ]);

        $matkulList = $this->parseLines($request->matkul_prasyarat);
        $batasList  = $this->parseLines($request->batas_minimum);

        if (count($matkulList) === 0 || count($batasList) === 0) {
            return back()->withInput()->with('error', 'Minimal isi 1 mata kuliah prasyarat dan 1 poin batas minimum!');
        }

        BankTopik::create([
            'kode_topik'       => strtoupper(trim($request->kode_topik)),
            'nama_topik'       => trim($request->nama_topik),
            'deskripsi'        => $request->deskripsi,
            'matkul_prasyarat' => $matkulList,
            'batas_minimum'    => $batasList,
            'estimasi_biaya'   => (int) $request->estimasi_biaya,
            'status'           => 'Aktif',
        ]);

        return redirect()->back()->with('success', 'Master topik baru berhasil ditambahkan dan langsung tersinkron ke SPK Mahasiswa!');
    }

    public function update(Request $request, $id)
    {
        $topik = BankTopik::findOrFail($id);

        $request->validate([
            'kode_topik'       => 'required|string|max:20|unique:bank_topiks,kode_topik,' . $id,
            'nama_topik'       => 'required|string|max:255',
            'deskripsi'        => 'nullable|string',
            'matkul_prasyarat' => 'required|string',
            'batas_minimum'    => 'required|string',
            'estimasi_biaya'   => 'required|integer|in:1,2,3',
            'status'           => 'required|in:Aktif,Nonaktif',
        ]);

        $matkulList = $this->parseLines($request->matkul_prasyarat);
        $batasList  = $this->parseLines($request->batas_minimum);

        if (count($matkulList) === 0 || count($batasList) === 0) {
            return back()->with('error', 'Minimal isi 1 mata kuliah prasyarat dan 1 poin batas minimum!');
        }

        $topik->update([
            'kode_topik'       => strtoupper(trim($request->kode_topik)),
            'nama_topik'       => trim($request->nama_topik),
            'deskripsi'        => $request->deskripsi,
            'matkul_prasyarat' => $matkulList,
            'batas_minimum'    => $batasList,
            'estimasi_biaya'   => (int) $request->estimasi_biaya,
            'status'           => $request->status,
        ]);

        return redirect()->back()->with('success', 'Master topik berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $topik = BankTopik::findOrFail($id);
        $topik->delete();

        return redirect()->back()->with('success', 'Topik berhasil dihapus dari Bank Topik!');
    }
}
