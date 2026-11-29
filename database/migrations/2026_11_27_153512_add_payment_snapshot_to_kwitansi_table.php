<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kwitansi', function (Blueprint $table) {

            $table->decimal('tagihan_sebelum_pembayaran', 18, 2)
                ->nullable()
                ->after('jumlah_pembayaran');

            $table->decimal('sisa_tagihan_saat_kwitansi', 18, 2)
                ->nullable()
                ->after('tagihan_sebelum_pembayaran');

            $table->string('status_invoice_saat_kwitansi', 30)
                ->nullable()
                ->after('sisa_tagihan_saat_kwitansi');

        });
    }

    public function down(): void
    {
        Schema::table('kwitansi', function (Blueprint $table) {

            $table->dropColumn([
                'tagihan_sebelum_pembayaran',
                'sisa_tagihan_saat_kwitansi',
                'status_invoice_saat_kwitansi',
            ]);

        });
    }
};