<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
 public function up(): void {
  Schema::table('order_pekerjaan', function(Blueprint $table) {
   $table->foreignId('tenant_id')->nullable()->constrained('tenants')->restrictOnDelete();
  });
 }
 public function down(): void {
  Schema::table('order_pekerjaan', function(Blueprint $table) { $table->dropConstrainedForeignId('tenant_id'); });
 }
};