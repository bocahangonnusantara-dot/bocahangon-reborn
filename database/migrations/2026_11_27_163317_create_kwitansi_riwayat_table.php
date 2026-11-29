<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kwitansi_riwayat', function (Blueprint $table) {

            // =========================================
            // 01. IDENTITAS RIWAYAT
            // =========================================

            $table->id();

            // =========================================
            // 02. REFERENSI KWITANSI
            // =========================================

            $table->foreignId('kwitansi_id')
                ->constrained('kwitansi')
                ->restrictOnDelete();

            // =========================================
            // 03. INFORMASI PERUBAHAN
            // =========================================

            $table->string('jenis_aktivitas', 30);

            $table->json('data_sebelum');

            $table->json('data_sesudah');

            $table->text('alasan');

            // =========================================
            // 04. PENGGUNA YANG MELAKUKAN PERUBAHAN
            // =========================================

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('nama_pengguna', 255);

            // =========================================
            // 05. WAKTU PERUBAHAN
            // =========================================

            $table->timestamp('created_at')
                ->useCurrent();

            // =========================================
            // 06. INDEX
            // =========================================

            $table->index([
                'kwitansi_id',
                'created_at',
            ]);

            $table->index('jenis_aktivitas');

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kwitansi_riwayat');
    }
};