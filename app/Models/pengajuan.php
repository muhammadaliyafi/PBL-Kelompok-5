<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengajuan extends Model
{
    use HasFactory;

    // Mengunci nama tabel ke pengajuan_topiks sesuai file migration!
    protected $table = 'pengajuan_topiks';

    protected $fillable = [
        'user_id',
        'topik',
        'judul_proposal',
        'deskripsi',
        'status',
    ];

    /**
     * Relasi balik ke User (Mahasiswa)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
