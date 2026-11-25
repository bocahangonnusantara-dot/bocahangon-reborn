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
        Schema::create('invoice_rincian', function (Blueprint $table) {

            $table->id();


            /* =========================================
               REFERENSI KELOMPOK INVOICE
            ========================================= */

            $table->foreignId('invoice_kelompok_id')
                ->constrained('invoice_kelompok')
                ->cascadeOnDelete();


            /* =========================================
               REFERENSI SUMBER DATA ORDER
            ========================================= */

            $table->string('jenis_rincian', 30);

            $table->string('sumber_tabel', 50);

            $table->unsignedBigInteger('sumber_id');


            /* =========================================
               RINCIAN TAGIHAN
            ========================================= */

            $table->text('uraian_biaya');

            $table->decimal('jumlah', 18, 2)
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

            $table->index([
                'invoice_kelompok_id',
                'urutan'
            ], 'invoice_rincian_kelompok_urutan_index');

            $table->unique([
                'sumber_tabel',
                'sumber_id'
            ], 'invoice_rincian_sumber_unique');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoice_rincian');
    }
};