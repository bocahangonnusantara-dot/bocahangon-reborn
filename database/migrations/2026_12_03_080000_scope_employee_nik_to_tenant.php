<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
 public function up(): void {
  if (DB::table('employees')->whereNull('tenant_id')->exists()) throw new RuntimeException('Unassigned employees');
  DB::statement('ALTER TABLE employees ADD UNIQUE INDEX employees_tenant_nik_unique (tenant_id, nik), DROP INDEX employees_nik_unique');
 }
 public function down(): void { throw new RuntimeException('Restore reviewed backup; no automatic downgrade'); }
};
