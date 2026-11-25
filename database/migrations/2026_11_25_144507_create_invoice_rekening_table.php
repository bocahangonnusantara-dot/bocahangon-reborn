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
        Schema::create('invoice_rekening', function (Blueprint $table) {

            $table->id();


            /* =========================================
               RELASI INVOICE
            ========================================= */

            $table->foreignId('invoice_id')
                ->constrained('invoice')
                ->cascadeOnDelete();


            /* =========================================
               INFORMASI REKENING PEMBAYARAN
            ========================================= */

            $table->string('nama_bank', 100);

            $table->string('nomor_rekening', 50);

            $table->string('atas_nama', 255);


            /* =========================================
               URUTAN REKENING
            ========================================= */

            $table->unsignedInteger('urutan')
                ->default(0);


            /* =========================================
               TIMESTAMP
            ========================================= */

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoice_rekening');
    }
};