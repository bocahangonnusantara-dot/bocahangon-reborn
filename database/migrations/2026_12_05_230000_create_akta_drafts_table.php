<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('akta_drafts', function(Blueprint $t) {
   $t->id(); $t->uuid('uuid')->unique();
   $t->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
   $t->foreignId('layanan_id')->constrained('layanan')->restrictOnDelete();
   $t->string('jenis_dokumen',20); $t->string('mode',20); $t->string('status',20);
   $t->string('judul'); $t->json('data_formulir');
   $t->unsignedInteger('schema_version')->default(1); $t->unsignedInteger('version')->default(1);
   $t->foreignId('created_by')->constrained('users')->restrictOnDelete();
   $t->foreignId('updated_by')->constrained('users')->restrictOnDelete();
   $t->timestamps(); $t->index(['tenant_id','layanan_id','status']);
  });
 }
 public function down(): void { Schema::dropIfExists('akta_drafts'); }
};