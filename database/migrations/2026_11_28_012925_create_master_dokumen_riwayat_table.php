<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('master_dokumen_riwayat', function (Blueprint $table) {

            $table->id();

            // RELASI MASTER DOKUMEN
            $table->foreignId('master_dokumen_id')
                ->constrained('master_dokumen')
                ->restrictOnDelete();

            // AKTIVITAS
            $table->enum('jenis_aktivitas', [
                'buat',
                'edit'
            ]);

            // SNAPSHOT PERUBAHAN
            $table->json('data_sebelum')->nullable();
            $table->json('data_sesudah')->nullable();

            // PENGGUNA
            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('nama_pengguna', 255);

            // WAKTU AKTIVITAS
            $table->timestamp('created_at')->useCurrent();

            // INDEX
            $table->index(
                ['master_dokumen_id', 'created_at'],
                'md_riwayat_dokumen_waktu_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('master_dokumen_riwayat');
    }
};