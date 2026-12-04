<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
public function up(): void { Schema::table('tenant_users',function(Blueprint $t){$t->unique(['tenant_id','id'],'tu_tenant_id_unique');});
Schema::create('tenant_user_roles',function(Blueprint $t){ $t->engine='InnoDB'; $t->unsignedBigInteger('tenant_id'); $t->unsignedBigInteger('tenant_user_id'); $t->unsignedBigInteger('role_id'); $t->primary(['tenant_user_id','role_id']); $t->foreign(['tenant_id','tenant_user_id'],'tur_member_fk')->references(['tenant_id','id'])->on('tenant_users')->restrictOnDelete(); $t->foreign(['tenant_id','role_id'],'tur_role_fk')->references(['tenant_id','id'])->on('roles')->restrictOnDelete(); }); }
public function down(): void { Schema::dropIfExists('tenant_user_roles'); Schema::table('tenant_users',function(Blueprint $t){$t->dropUnique('tu_tenant_id_unique');}); }
};
