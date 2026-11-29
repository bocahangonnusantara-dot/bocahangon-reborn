<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nomor_urut_kwitansi', function (Blueprint $table) {

            $table->id();

            // 01. Periode Penomoran
            $table->unsignedSmallInteger('tahun');

            $table->unsignedTinyInteger('bulan');

            // 02. Nomor Urut Terakhir
            $table->unsignedInteger('nomor_terakhir')
                ->default(0);

            // 03. Riwayat Data
            $table->timestamps();

            // 04. Satu Penomoran untuk Setiap Periode
            $table->unique(['tahun', 'bulan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nomor_urut_kwitansi');
    }
};