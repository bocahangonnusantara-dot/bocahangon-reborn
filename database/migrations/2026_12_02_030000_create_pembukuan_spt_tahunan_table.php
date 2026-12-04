<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('pembukuan_spt_tahunan', function (Blueprint $table) {
   $table->id();
   $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
   $table->unsignedSmallInteger('tahun_pajak');
   $table->unsignedInteger('pembetulan')->default(0);
   $table->enum('metode',['nppn','pembukuan']);
   $table->enum('status',['draft','siap_lapor','dilaporkan'])->default('draft');
   foreach (['bruto','pph_terutang','kredit_pajak','selisih_pajak'] as $field) $table->decimal($field,20,2)->nullable();
   $table->json('snapshot')->nullable();
   $table->timestamps();
   $table->unique(['user_id','tahun_pajak','pembetulan'],'spt_user_tahun_pembetulan_unique');
  });
 }
 public function down(): void { Schema::dropIfExists('pembukuan_spt_tahunan'); }
};
