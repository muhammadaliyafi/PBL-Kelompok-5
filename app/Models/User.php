<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Pengajuan;
use App\Models\Ploting;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nip',
        'nim',
        'nama',
        'email',
        'prodi',
        'jurusan',
        'angkatan',
        'keahlian',
        'password',
        'role',
        'google_id',
        'catatan_verifikasi',
        'status_verifikasi',
    ];

    /**
     * Attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    /**
     * Relasi ke Pengajuan Topik
     */
    /**
     * Relasi ke Pengajuan Topik/Proposal Mahasiswa
     */
    public function pengajuanTopik()
    {
        return $this->hasOne(Pengajuan::class, 'user_id');
    }

    public function ploting()
    {
        return $this->hasOne(Ploting::class, 'mahasiswa_id');
    }
}
