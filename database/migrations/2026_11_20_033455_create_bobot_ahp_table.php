<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bobot_ahp', function (Blueprint $table) {
            $table->id();
            $table->json('matriks_json')->nullable();
            $table->decimal('bobot_minat', 8, 4)->default(0.4000);
            $table->decimal('bobot_nilai', 8, 4)->default(0.4000);
            $table->decimal('bobot_biaya', 8, 4)->default(0.2000);
            $table->decimal('consistency_ratio', 8, 4)->default(0.0000);
            $table->timestamps();
        });

        // Data default awal (konsisten: matriks identitas 1 semua -> CR = 0)
        DB::table('bobot_ahp')->insert([
            'matriks_json' => json_encode([
                '1_1' => '1',
                '1_2' => '1',
                '1_3' => '1',
                '2_1' => '1',
                '2_2' => '1',
                '2_3' => '1',
                '3_1' => '1',
                '3_2' => '1',
                '3_3' => '1',
            ]),
            'bobot_minat'       => 0.3333,
            'bobot_nilai'       => 0.3333,
            'bobot_biaya'       => 0.3334,
            'consistency_ratio' => 0.0000,
            'created_at'        => now(),
            'updated_at'        => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('bobot_ahp');
    }
};
