<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nomor_urut_tanda_terima', function (Blueprint $table) {

            $table->id();

            // PERIODE PENOMORAN
            $table->unsignedSmallInteger('tahun');

            $table->unsignedTinyInteger('bulan');

            // NOMOR TERAKHIR
            $table->unsignedInteger('nomor_terakhir')->default(0);

            $table->timestamps();

            // SATU NOMOR URUT UNTUK SETIAP PERIODE
            $table->unique([
                'tahun',
                'bulan'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nomor_urut_tanda_terima');
    }
};