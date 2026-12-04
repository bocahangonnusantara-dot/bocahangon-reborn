<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembukuan_piutang_riwayat', function (Blueprint $table) {

            $table->id();


            // 01. RELASI DATA PIUTANG

            $table->foreignId('piutang_id')
                ->constrained('pembukuan_piutang')
                ->restrictOnDelete();


            // 02. JENIS AKTIVITAS

            $table->string('jenis_aktivitas', 30)
                ->index();


            // 03. SNAPSHOT PERUBAHAN DATA

            $table->json('data_sebelum')
                ->nullable();

            $table->json('data_sesudah')
                ->nullable();


            // 04. ALASAN PERUBAHAN

            $table->text('alasan')
                ->nullable();


            // 05. IDENTITAS PENGGUNA

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('nama_pengguna', 255);


            // 06. WAKTU AKTIVITAS

            $table->timestamp('created_at')
                ->useCurrent();


            // 07. INDEX RIWAYAT AKTIVITAS

            $table->index([
                'piutang_id',
                'created_at',
            ]);

        });
    }

    public function down(): void
    {
        Schema::dropIfExists(
            'pembukuan_piutang_riwayat'
        );
    }
};