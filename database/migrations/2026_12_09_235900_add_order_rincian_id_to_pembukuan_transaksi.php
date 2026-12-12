<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::table('pembukuan_transaksi', function (Blueprint $table) {
            $table->foreignId('order_rincian_id')->nullable()->constrained('order_pekerjaan_rincian')->restrictOnDelete();
        });
    }
    public function down(): void {
        Schema::table('pembukuan_transaksi', function (Blueprint $table) {
            $table->dropConstrainedForeignId('order_rincian_id');
        });
    }
};
