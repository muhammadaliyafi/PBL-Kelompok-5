<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengajuanJudul extends Model
{
    // Baris protected $connection = 'mysql_friend'; kita hapus 
    // biar otomatis ngikutin database utama di .env (yaitu 'sipeta')

    protected $table = 'pengajuan_juduls';

    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(FriendUser::class, 'user_id');
    }
}
