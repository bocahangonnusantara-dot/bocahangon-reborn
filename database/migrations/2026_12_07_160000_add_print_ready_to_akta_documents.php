<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::table('akta_documents',function(Blueprint $table){
   $table->foreignId('siap_cetak_by')->nullable()->constrained('users')->restrictOnDelete();
   $table->timestamp('siap_cetak_at')->nullable();
  });
  Schema::create('akta_document_print_events',function(Blueprint $table){
   $table->id();
   $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
   $table->foreignId('akta_draft_id')->constrained('akta_drafts')->restrictOnDelete();
   $table->foreignId('akta_document_id')->constrained('akta_documents')->restrictOnDelete();
   $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
   $table->string('event',20);
   $table->timestamp('created_at');
  });
 }
 public function down(): void { throw new \RuntimeException('Destructive rollback disabled'); }
};
