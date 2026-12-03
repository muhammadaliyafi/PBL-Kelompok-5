<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bank_topiks', function (Blueprint $table) {
            $table->json('matkul_prasyarat')->nullable()->after('deskripsi');
            $table->json('batas_minimum')->nullable()->after('matkul_prasyarat');
            $table->unsignedTinyInteger('estimasi_biaya')->default(2)->after('batas_minimum'); // 1=Rendah, 2=Sedang, 3=Tinggi
        });
    }

    public function down(): void
    {
        Schema::table('bank_topiks', function (Blueprint $table) {
            $table->dropColumn(['matkul_prasyarat', 'batas_minimum', 'estimasi_biaya']);
        });
    }
};
