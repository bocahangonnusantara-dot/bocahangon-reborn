<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tanda_terima_riwayat', function (Blueprint $table) {

            $table->id();

            // RELASI TANDA TERIMA
            $table->foreignId('tanda_terima_id')
                ->constrained('tanda_terima')
                ->restrictOnDelete();

            // JENIS AKTIVITAS
            $table->string('jenis_aktivitas', 30);

            // SNAPSHOT DATA
            $table->json('data_sebelum')->nullable();

            $table->json('data_sesudah')->nullable();

            // ALASAN PERUBAHAN ATAU PENGHAPUSAN
            $table->text('alasan')->nullable();

            // IDENTITAS PENGGUNA
            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('nama_pengguna');

            // WAKTU AKTIVITAS
            $table->timestamp('created_at')->useCurrent();

            // INDEX RIWAYAT
            $table->index([
                'tanda_terima_id',
                'created_at'
            ]);

            $table->index('jenis_aktivitas');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tanda_terima_riwayat');
    }
};