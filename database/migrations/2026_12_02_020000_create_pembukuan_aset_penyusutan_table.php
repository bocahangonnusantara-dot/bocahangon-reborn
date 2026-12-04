<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
 public function up():void {
  $induk=DB::table('pembukuan_akun')->where('kode_akun','1000')->first();
  if(!$induk) throw new RuntimeException('Akun induk aset tidak tersedia.');
  foreach(['1900','1910','1920','1930','1940'] as $kode) if(DB::table('pembukuan_akun')->where('kode_akun',$kode)->exists()) throw new RuntimeException('Kode akun sudah digunakan: '.$kode);
  Schema::create('pembukuan_aset_penyusutan',function(Blueprint $t){
   $t->id(); $t->foreignId('aset_id')->constrained('pembukuan_aset')->restrictOnDelete(); $t->string('periode',7); $t->unsignedSmallInteger('masa_manfaat');
   foreach(['nilai_residu','nominal','akumulasi','nilai_buku'] as $c)$t->decimal($c,18,2);
   $t->foreignId('transaksi_id')->nullable()->unique()->constrained('pembukuan_transaksi')->restrictOnDelete(); $t->foreignId('user_id')->constrained('users')->restrictOnDelete(); $t->timestamps(); $t->unique(['aset_id','periode']);
  });
  DB::transaction(function() use($induk){
   $base=['kelompok_akun'=>'aset','jenis_akun'=>'aset','saldo_normal'=>'kredit','is_active'=>true,'user_id'=>$induk->user_id,'created_at'=>now(),'updated_at'=>now()];
   $id=DB::table('pembukuan_akun')->insertGetId($base+['parent_id'=>$induk->id,'kode_akun'=>'1900','nama_akun'=>'Akumulasi Penyusutan','is_posting'=>false]);
   foreach(['1910'=>'Bangunan','1920'=>'Kendaraan','1930'=>'Peralatan dan Inventaris','1940'=>'Aset Lainnya'] as $k=>$n)DB::table('pembukuan_akun')->insert($base+['parent_id'=>$id,'kode_akun'=>$k,'nama_akun'=>'Akumulasi Penyusutan '.$n,'is_posting'=>true]);
  });
 }
 public function down():void {
  if(DB::table('pembukuan_aset_penyusutan')->exists())throw new RuntimeException('Riwayat penyusutan tidak boleh dihapus.');
  DB::table('pembukuan_akun')->whereIn('kode_akun',['1910','1920','1930','1940'])->delete(); DB::table('pembukuan_akun')->where('kode_akun','1900')->delete(); Schema::dropIfExists('pembukuan_aset_penyusutan');
 }
};
