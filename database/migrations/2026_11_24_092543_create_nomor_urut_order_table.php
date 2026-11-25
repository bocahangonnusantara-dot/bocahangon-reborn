<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nomor_urut_order', function (Blueprint $table) {

            $table->id();


            // PERIODE PENOMORAN ORDER

            $table->unsignedSmallInteger('tahun');

            $table->unsignedTinyInteger('bulan');


            // NOMOR URUT TERAKHIR

            $table->unsignedInteger('nomor_terakhir')
                ->default(0);


            // WAKTU PENCATATAN

            $table->timestamps();


            // PERIODE PENOMORAN UNIK

            $table->unique(
                ['tahun', 'bulan'],
                'nomor_urut_order_periode_unique'
            );

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nomor_urut_order');
    }
};