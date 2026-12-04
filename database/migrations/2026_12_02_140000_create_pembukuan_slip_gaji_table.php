<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void {
 Schema::create('pembukuan_slip_gaji',function(Blueprint $t){
 $t->id(); $t->foreignId('employee_id')->constrained('employees')->restrictOnDelete();
 $t->foreignId('user_id')->constrained('users')->restrictOnDelete();
 $t->string('nama_karyawan'); $t->string('jabatan')->nullable();
 $t->unsignedSmallInteger('tahun'); $t->unsignedTinyInteger('bulan');
 foreach(['gaji_pokok','transport','makan','bonus','tambahan','kasbon','pph21','bpjs','potongan','bruto','total_potongan','neto'] as $f) $t->unsignedBigInteger($f)->default(0);
 $t->string('status',30)->default('belum_dibayar'); $t->text('keterangan')->nullable();
 $t->unique(['employee_id','tahun','bulan'],'slip_gaji_periode_unique');
 $t->index(['user_id','tahun','bulan']); $t->timestamps();
 }); }
 public function down():void {Schema::dropIfExists('pembukuan_slip_gaji');}
};
