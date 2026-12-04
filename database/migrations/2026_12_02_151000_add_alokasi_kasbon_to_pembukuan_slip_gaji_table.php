<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { Schema::table('pembukuan_slip_gaji',function(Blueprint $table){$table->json('alokasi_kasbon')->nullable();}); }
 public function down(): void { Schema::table('pembukuan_slip_gaji',function(Blueprint $table){$table->dropColumn('alokasi_kasbon');}); }
};
