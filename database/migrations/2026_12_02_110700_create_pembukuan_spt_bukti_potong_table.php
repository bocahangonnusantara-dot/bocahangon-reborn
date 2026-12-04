<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('pembukuan_spt_bukti_potong',function(Blueprint $t){
   $t->id(); $t->foreignId('spt_id')->constrained('pembukuan_spt_tahunan')->restrictOnDelete();
   $t->string('nomor',150); $t->string('pemotong'); $t->string('npwp',32); $t->enum('jenis',['21','23']);
   $t->enum('profesi',['notaris','ppat']); $t->unsignedTinyInteger('masa'); $t->date('tanggal');
   $t->decimal('bruto',18,0); $t->decimal('dpp',18,0); $t->decimal('potongan',18,0);
   $t->enum('status',['diterima','terverifikasi','perlu_koreksi','dibatalkan'])->default('diterima');
   $t->string('dokumen')->nullable(); $t->text('catatan')->nullable(); $t->timestamps();
   $t->unique(['spt_id','npwp','nomor'],'spt_bupot_unique');
  });
 }
 public function down(): void { Schema::dropIfExists('pembukuan_spt_bukti_potong'); }
};
