<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pembukuan_hutang', function (Blueprint $table) {

            // =========================================
            // 01. IDENTITAS PERMINTAAN PENYIMPANAN
            // =========================================

            $table->uuid('request_id')
                ->after('nomor_hutang')
                ->nullable()
                ->unique();


            // =========================================
            // 02. IDENTITAS ISI PERMINTAAN AWAL
            // =========================================

            $table->string('request_hash', 64)
                ->after('request_id')
                ->nullable();

        });
    }


    public function down(): void
    {
        Schema::table('pembukuan_hutang', function (Blueprint $table) {

            $table->dropUnique(['request_id']);

            $table->dropColumn([
                'request_id',
                'request_hash',
            ]);

        });
    }
};