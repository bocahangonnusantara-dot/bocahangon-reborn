<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { Schema::create('pembukuan_spt_hutang',function(Blueprint $t){
 $t->id(); $t->foreignId('spt_id')->constrained('pembukuan_spt_tahunan')->restrictOnDelete();
 $t->string('sumber',30); $t->string('referensi',191); $t->string('kode',20)->nullable(); $t->string('nama'); $t->unsignedSmallInteger('tahun')->nullable(); $t->decimal('nilai',18,2); $t->text('catatan')->nullable(); $t->date('tanggal_acuan'); $t->timestamps(); $t->unique(['spt_id','sumber','referensi'],'spt_hutang_sumber_unique');
 }); }
 public function down(): void { Schema::dropIfExists('pembukuan_spt_hutang'); }
};
