<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('serah_terima_riwayat', function (Blueprint $table) {

            $table->id();

            $table->foreignId('serah_terima_id')
                ->constrained('serah_terima')
                ->restrictOnDelete();

            $table->string('jenis_aktivitas', 30);

            $table->json('data_sebelum')->nullable();

            $table->json('data_sesudah')->nullable();

            $table->text('alasan')->nullable();

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('nama_pengguna');

            $table->timestamp('created_at')->useCurrent();

            $table->index(['serah_terima_id', 'created_at']);

            $table->index('jenis_aktivitas');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('serah_terima_riwayat');
    }
};