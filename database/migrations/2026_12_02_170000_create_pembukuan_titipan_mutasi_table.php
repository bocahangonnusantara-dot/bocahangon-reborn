<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { Schema::create('pembukuan_titipan_mutasi',function(Blueprint $t){
 $t->id(); $t->foreignId('invoice_id')->constrained('invoice')->restrictOnDelete();
 $t->foreignId('invoice_rincian_id')->constrained('invoice_rincian')->restrictOnDelete();
 $t->foreignId('user_id')->constrained('users')->restrictOnDelete();
 $t->uuid('request_id')->unique(); $t->enum('jenis',['penggunaan','pengembalian']); $t->date('tanggal'); $t->decimal('jumlah',18,2); $t->enum('metode',['tunai','transfer']); $t->string('penerima',200); $t->string('bukti',150); $t->text('keterangan'); $t->timestamps();
 }); }
 public function down(): void { Schema::dropIfExists('pembukuan_titipan_mutasi'); }
};
