<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { Schema::table('akta_documents',function(Blueprint $table){ $table->foreignId('dokumen_sumber_id')->nullable()->constrained('akta_documents')->restrictOnDelete(); $table->text('catatan_revisi')->nullable(); }); }
 public function down(): void { throw new \RuntimeException('Destructive rollback disabled'); }
};
