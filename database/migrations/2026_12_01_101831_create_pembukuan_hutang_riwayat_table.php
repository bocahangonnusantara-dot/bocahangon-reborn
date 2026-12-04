<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembukuan_hutang_riwayat', function (Blueprint $table) {

            $table->id();


            // RELASI DATA HUTANG

            $table->foreignId('hutang_id')
                ->constrained('pembukuan_hutang')
                ->restrictOnDelete();


            // JENIS AKTIVITAS

            $table->string('jenis_aktivitas', 30)
                ->index();


            // SNAPSHOT PERUBAHAN DATA

            $table->json('data_sebelum')
                ->nullable();

            $table->json('data_sesudah')
                ->nullable();


            // ALASAN PERUBAHAN

            $table->text('alasan')
                ->nullable();


            // IDENTITAS PENGGUNA

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('nama_pengguna', 255);


            // WAKTU AKTIVITAS

            $table->timestamp('created_at')
                ->useCurrent();


            // INDEX RIWAYAT AKTIVITAS

            $table->index([
                'hutang_id',
                'created_at',
            ]);

        });
    }


    public function down(): void
    {
        Schema::dropIfExists('pembukuan_hutang_riwayat');
    }
};