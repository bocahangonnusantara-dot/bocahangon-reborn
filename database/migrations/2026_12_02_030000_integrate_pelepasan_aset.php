<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
 public function up():void {
  $parents=[];
  foreach(['4000','5000'] as $kode){$parents[$kode]=DB::table('pembukuan_akun')->where('kode_akun',$kode)->first(); if(!$parents[$kode]) throw new RuntimeException('Akun induk tidak tersedia: '.$kode);}
  foreach(['4400','5950'] as $kode) if(DB::table('pembukuan_akun')->where('kode_akun',$kode)->exists()) throw new RuntimeException('Kode akun sudah digunakan: '.$kode);
  Schema::table('pembukuan_aset_pelepasan',function(Blueprint $t){$t->foreignId('transaksi_id')->nullable()->unique()->constrained('pembukuan_transaksi')->restrictOnDelete(); foreach(['akumulasi_penyusutan','nilai_buku','laba_rugi'] as $c)$t->decimal($c,18,2)->nullable();});
  DB::transaction(function() use($parents){foreach([['4400','Laba Pelepasan Aset','4000','pendapatan','pemasukan','kredit'],['5950','Rugi Pelepasan Aset','5000','beban','pengeluaran','debit']] as [$kode,$nama,$parent,$kelompok,$jenis,$normal]) DB::table('pembukuan_akun')->insert(['parent_id'=>$parents[$parent]->id,'kode_akun'=>$kode,'nama_akun'=>$nama,'kelompok_akun'=>$kelompok,'jenis_akun'=>$jenis,'saldo_normal'=>$normal,'is_posting'=>true,'is_active'=>true,'user_id'=>$parents[$parent]->user_id,'created_at'=>now(),'updated_at'=>now()]);});
 }
 public function down():void {
  if(DB::table('pembukuan_aset_pelepasan')->whereNotNull('transaksi_id')->exists()) throw new RuntimeException('Riwayat jurnal pelepasan tidak boleh dihapus.');
  DB::table('pembukuan_akun')->whereIn('kode_akun',['4400','5950'])->delete();
  Schema::table('pembukuan_aset_pelepasan',function(Blueprint $t){$t->dropConstrainedForeignId('transaksi_id');$t->dropColumn(['akumulasi_penyusutan','nilai_buku','laba_rugi']);});
 }
};
