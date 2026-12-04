<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
 public function up(): void {
  Schema::create('peraturan_kategori', function(Blueprint $table) {
   $table->id(); $table->string('nama',150)->unique(); $table->text('deskripsi')->nullable();
   $table->unsignedInteger('urutan')->default(0); $table->boolean('aktif')->default(true); $table->timestamps();
  });
  $data = [
            ['Jabatan Notaris', 'Undang-undang dan ketentuan jabatan Notaris'],
            ['Jabatan PPAT', 'Ketentuan jabatan PPAT'],
            ['Pertanahan', 'Hak atas tanah dan pendaftaran tanah'],
            ['Badan Hukum', 'Perseroan, yayasan dan perkumpulan'],
            ['Badan Usaha', 'Ketentuan badan usaha'],
            ['Perpajakan', 'Pajak pusat dan daerah'],
            ['Hukum Perdata', 'Perjanjian dan hubungan keperdataan'],
            ['Hukum Waris', 'Ketentuan pewarisan'],
            ['Perbankan & Jaminan', 'Kredit dan jaminan'],
            ['Kenotariatan & Etika', 'Kode etik dan profesi'],
            ['Perizinan Berusaha', 'Ketentuan perizinan'],
            ['Peraturan Lainnya', 'Referensi hukum lainnya'],
        ];
  foreach ($data as $i => [$nama,$deskripsi]) DB::table('peraturan_kategori')->insert(['nama'=>$nama,'deskripsi'=>$deskripsi,'urutan'=>$i+1,'aktif'=>true,'created_at'=>now(),'updated_at'=>now()]);
 }
 public function down(): void { Schema::dropIfExists('peraturan_kategori'); }
};
