<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { Schema::table('peraturan',function(Blueprint $t){$t->string('pdf_path')->nullable(); $t->softDeletes();}); }
 public function down(): void { Schema::table('peraturan',function(Blueprint $t){$t->dropColumn('pdf_path');$t->dropSoftDeletes();}); }
};
