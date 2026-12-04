<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { Schema::table('pembukuan_spt_tahunan',function(Blueprint $t){
 $t->date('sinkron_harta')->nullable(); $t->date('sinkron_hutang')->nullable(); $t->timestamp('finalisasi_at')->nullable(); $t->date('tanggal_lapor')->nullable(); $t->string('nomor_bpe',150)->nullable(); $t->string('dokumen_bpe')->nullable(); $t->json('arsip_final')->nullable();
 }); Schema::create('pembukuan_spt_riwayat',function(Blueprint $t){$t->id();$t->foreignId('spt_id')->constrained('pembukuan_spt_tahunan')->restrictOnDelete();$t->foreignId('user_id')->constrained('users')->restrictOnDelete();$t->string('aktivitas',40);$t->text('catatan')->nullable();$t->timestamp('created_at');}); }
 public function down(): void { Schema::dropIfExists('pembukuan_spt_riwayat'); Schema::table('pembukuan_spt_tahunan',fn(Blueprint $t)=>$t->dropColumn(['sinkron_harta','sinkron_hutang','finalisasi_at','tanggal_lapor','nomor_bpe','dokumen_bpe','arsip_final'])); }
};
