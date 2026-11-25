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
        Schema::create('invoice_kelompok', function (Blueprint $table) {

            $table->id();


            /* =========================================
               REFERENSI INVOICE
            ========================================= */

            $table->foreignId('invoice_id')
                ->constrained('invoice')
                ->cascadeOnDelete();


            /* =========================================
               REFERENSI OBJEK PEKERJAAN
            ========================================= */

            $table->string('objek_uuid', 100)
                ->nullable();


            /* =========================================
               INFORMASI KELOMPOK TAGIHAN
            ========================================= */

            $table->string('nama_kelompok');

            $table->decimal('subtotal', 18, 2)
                ->default(0);

            $table->unsignedInteger('urutan')
                ->default(0);


            /* =========================================
               TIMESTAMP
            ========================================= */

            $table->timestamps();


            /* =========================================
               INDEX DATABASE
            ========================================= */

            $table->index('objek_uuid');

            $table->index([
                'invoice_id',
                'urutan'
            ]);

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoice_kelompok');
    }
};