<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BankTopik extends Model
{
    use HasFactory;

    protected $table = 'bank_topiks';

    protected $fillable = [
        'kode_topik',
        'nama_topik',
        'deskripsi',
        'matkul_prasyarat',
        'batas_minimum',
        'estimasi_biaya',
        'status',
    ];

    protected $casts = [
        'matkul_prasyarat' => 'array',
        'batas_minimum'    => 'array',
        'estimasi_biaya'   => 'integer',
    ];

    /**
     * Ambil seluruh topik berstatus Aktif dalam format array terstruktur untuk SPK Mahasiswa
     */
    public static function getMasterAlternatif(): array
    {
        return self::where('status', 'Aktif')
            ->orderBy('kode_topik', 'asc')
            ->get()
            ->mapWithKeys(function ($topik) {
                return [
                    $topik->kode_topik => [
                        'nama'          => $topik->nama_topik,
                        'deskripsi'     => $topik->deskripsi,
                        'matkul'        => is_array($topik->matkul_prasyarat) ? $topik->matkul_prasyarat : [],
                        'batas_minimum' => is_array($topik->batas_minimum) ? $topik->batas_minimum : [],
                        'biaya'         => (int) ($topik->estimasi_biaya ?? 2),
                    ],
                ];
            })
            ->toArray();
    }
}
