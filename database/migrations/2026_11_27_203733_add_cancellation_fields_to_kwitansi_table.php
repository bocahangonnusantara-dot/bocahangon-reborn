<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kwitansi', function (Blueprint $table) {

            // STATUS KWITANSI
            $table->string('status', 30)
                ->default('aktif')
                ->after('keterangan')
                ->index();

            // WAKTU PEMBATALAN
            $table->timestamp('dibatalkan_at')
                ->nullable()
                ->after('status');

            // PENGGUNA YANG MEMBATALKAN
            $table->foreignId('dibatalkan_oleh')
                ->nullable()
                ->after('dibatalkan_at')
                ->constrained('users')
                ->restrictOnDelete();

            // ALASAN PEMBATALAN
            $table->text('alasan_pembatalan')
                ->nullable()
                ->after('dibatalkan_oleh');

        });
    }

    public function down(): void
    {
        Schema::table('kwitansi', function (Blueprint $table) {

            $table->dropForeign(['dibatalkan_oleh']);

            $table->dropIndex(['status']);

            $table->dropColumn([
                'status',
                'dibatalkan_at',
                'dibatalkan_oleh',
                'alasan_pembatalan',
            ]);

        });
    }
};