<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('kwitansi_alokasi', function (Blueprint $t) {
            $t->id();
            $t->foreignId('kwitansi_id')->unique()->constrained('kwitansi')->restrictOnDelete();
            $t->foreignId('invoice_id')->constrained('invoice')->restrictOnDelete();
            $t->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $t->string('metode', 30);
            $t->decimal('total_pembayaran',18,2);
            $t->decimal('total_sisa_sesudah',18,2);
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('kwitansi_alokasi'); }
};
