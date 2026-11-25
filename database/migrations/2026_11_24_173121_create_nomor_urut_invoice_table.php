<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('nomor_urut_invoice', function (Blueprint $table) {

            $table->id();


            /* =========================================
               PERIODE PENOMORAN INVOICE
            ========================================= */

            $table->unsignedSmallInteger('tahun');

            $table->unsignedTinyInteger('bulan');


            /* =========================================
               NOMOR URUT TERAKHIR
            ========================================= */

            $table->unsignedInteger('nomor_terakhir')
                ->default(0);


            /* =========================================
               TIMESTAMP
            ========================================= */

            $table->timestamps();


            /* =========================================
               UNIQUE INDEX
            ========================================= */

            $table->unique([
                'tahun',
                'bulan'
            ]);

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nomor_urut_invoice');
    }
};