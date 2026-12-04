<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
public function up(): void { 
Schema::create('permissions',function(Blueprint $t){ $t->engine='InnoDB'; $t->id(); $t->string('kode',120)->unique(); $t->string('nama',150); $t->timestamps(); }); }
public function down(): void { Schema::dropIfExists('permissions');  }
};
