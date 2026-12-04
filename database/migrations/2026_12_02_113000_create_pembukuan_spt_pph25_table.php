<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { Schema::create('pembukuan_spt_pph25',function(Blueprint $t){
 $t->id(); $t->foreignId('spt_id')->constrained('pembukuan_spt_tahunan')->restrictOnDelete();
 $t->unsignedTinyInteger('masa'); $t->date('tanggal'); $t->string('ntpn',16)->unique(); $t->decimal('nominal',18,0);
 $t->enum('status',['diterima','terverifikasi','perlu_koreksi','dibatalkan'])->default('diterima'); $t->string('dokumen')->nullable(); $t->text('catatan')->nullable(); $t->timestamps(); $t->index(['spt_id','masa']);
 }); }
 public function down(): void { Schema::dropIfExists('pembukuan_spt_pph25'); }
};
