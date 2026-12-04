<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
 public function up(): void {
 Schema::create('link_kategori', function(Blueprint $t){$t->id();$t->foreignId('user_id')->nullable()->constrained('users')->restrictOnDelete();$t->string('nama',150);$t->text('deskripsi')->nullable();$t->unsignedInteger('urutan')->default(0);$t->boolean('aktif')->default(true);$t->timestamps();$t->unique(['user_id','nama']);});
 Schema::create('link_website', function(Blueprint $t){$t->id();$t->foreignId('kategori_id')->constrained('link_kategori')->restrictOnDelete();$t->foreignId('user_id')->nullable()->constrained('users')->restrictOnDelete();$t->string('nama',150);$t->string('url',2048);$t->text('deskripsi')->nullable();$t->unsignedInteger('urutan')->default(0);$t->boolean('aktif')->default(true);$t->timestamps();});
 $groups=['Administrasi Hukum Umum','ATR / BPN','Perpajakan','Perizinan Berusaha','JDIH','Organisasi Profesi','Pemerintah Daerah','Website Lainnya'];
 $ids=[];foreach($groups as $i=>$name){$ids[]=DB::table('link_kategori')->insertGetId(['nama'=>$name,'urutan'=>$i+1,'created_at'=>now(),'updated_at'=>now()]);}
 foreach([[0,'AHU Online','https://www.ahu.go.id/'],[0,'Layanan AHU V2','https://layanan.ahu.go.id/'],[2,'Informasi Coretax DJP','https://www.pajak.go.id/id/coretaxdjp'],[3,'OSS Indonesia','https://oss.go.id/'],[4,'Database Peraturan BPK','https://peraturan.bpk.go.id/']] as $r){DB::table('link_website')->insert(['kategori_id'=>$ids[$r[0]],'nama'=>$r[1],'url'=>$r[2],'created_at'=>now(),'updated_at'=>now()]);}
 }
 public function down(): void {Schema::dropIfExists('link_website');Schema::dropIfExists('link_kategori');}
};
