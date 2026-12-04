<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('kwitansi_alokasi_rincian', function (Blueprint $t) {
            $t->id();
            $t->foreignId('alokasi_id')->constrained('kwitansi_alokasi')->restrictOnDelete();
            $t->foreignId('invoice_rincian_id')->constrained('invoice_rincian')->restrictOnDelete();
            $t->text('uraian_biaya');
            $t->boolean('titipan_terkonfirmasi');
            $t->decimal('sisa_sebelum',18,2);
            $t->decimal('jumlah',18,2);
            $t->decimal('sisa_sesudah',18,2);
            $t->unique(['alokasi_id','invoice_rincian_id'],'kwt_alokasi_rincian_unique');
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('kwitansi_alokasi_rincian'); }
};
