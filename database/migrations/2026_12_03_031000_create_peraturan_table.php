<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('peraturan', function(Blueprint $t) {
   $t->id(); $t->string('jenis_peraturan',50); $t->string('nomor',100); $t->unsignedSmallInteger('tahun'); $t->string('judul',500); $t->string('instansi_penerbit',150);
   foreach(['tanggal_penetapan','tanggal_pengundangan','tanggal_berlaku'] as $field) $t->date($field)->nullable();
   $t->string('status',30)->default('belum_diverifikasi'); $t->string('url_sumber',2048)->nullable(); $t->text('kata_kunci')->nullable(); $t->text('catatan_internal')->nullable(); $t->timestamps();
   $t->unique(['jenis_peraturan','nomor','tahun','instansi_penerbit'],'peraturan_identitas_unique');
  });
  Schema::create('peraturan_kategori_relasi',function(Blueprint $t){
   $t->foreignId('peraturan_id')->constrained('peraturan')->cascadeOnDelete(); $t->foreignId('kategori_id')->constrained('peraturan_kategori')->restrictOnDelete(); $t->primary(['peraturan_id','kategori_id']);
  });
 }
 public function down(): void { Schema::dropIfExists('peraturan_kategori_relasi'); Schema::dropIfExists('peraturan'); }
};
