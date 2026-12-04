<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { Schema::table('pembukuan_spt_bukti_potong',function(Blueprint $table){ $table->decimal('tarif',7,4)->nullable()->after('dpp'); }); }
 public function down(): void { Schema::table('pembukuan_spt_bukti_potong',function(Blueprint $table){ $table->dropColumn('tarif'); }); }
};
