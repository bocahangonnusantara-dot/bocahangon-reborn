<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nomor_urut_piutang', function (Blueprint $table) {

            $table->id();


            // 01. PERIODE PENOMORAN

            $table->unsignedSmallInteger('tahun');

            $table->unsignedTinyInteger('bulan');


            // 02. NOMOR URUT TERAKHIR

            $table->unsignedInteger('nomor_terakhir')
                ->default(0);


            // 03. WAKTU PENCATATAN

            $table->timestamps();


            // 04. PENOMORAN UNIK PER PERIODE

            $table->unique([
                'tahun',
                'bulan',
            ]);

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nomor_urut_piutang');
    }
};