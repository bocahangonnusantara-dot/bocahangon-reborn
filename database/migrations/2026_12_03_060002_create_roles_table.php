<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
public function up(): void { 
Schema::create('roles',function(Blueprint $t){ $t->engine='InnoDB'; $t->id(); $t->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
$t->string('kode',80); $t->string('nama',150); $t->boolean('is_system')->default(false); $t->timestamps();
$t->unique(['tenant_id','kode']); $t->unique(['tenant_id','id']); }); }
public function down(): void { Schema::dropIfExists('roles');  }
};
