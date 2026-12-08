<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('akta_documents', function(Blueprint $t) {
   $t->id(); $t->uuid('uuid')->unique();
   $t->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
   $t->foreignId('akta_draft_id')->constrained('akta_drafts')->restrictOnDelete();
   $t->string('jenis_dokumen',20); $t->unsignedInteger('versi_dokumen');
   $t->unsignedInteger('versi_data'); $t->string('mode_dokumen',20);
   $t->string('sumber_dokumen',20); $t->string('nama_file');
   $t->string('storage_path')->unique(); $t->string('mime_type',100);
   $t->unsignedBigInteger('ukuran_file'); $t->char('sha256',64);
   $t->string('status',20)->default('draft');
   $t->foreignId('created_by')->constrained('users')->restrictOnDelete();
   $t->timestamps();
   $t->unique(['akta_draft_id','jenis_dokumen','versi_dokumen'],'akta_doc_version_unique');
   $t->index(['tenant_id','akta_draft_id']);
  });
 }
 public function down(): void { throw new RuntimeException('Automatic destructive rollback disabled; preserve document history.'); }
};
