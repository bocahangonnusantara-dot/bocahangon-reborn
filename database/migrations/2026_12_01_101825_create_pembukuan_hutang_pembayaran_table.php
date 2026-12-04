<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembukuan_hutang_pembayaran', function (Blueprint $table) {

            $table->id();


            // RELASI DATA HUTANG

            $table->foreignId('hutang_id')
                ->constrained('pembukuan_hutang')
                ->restrictOnDelete();


            // RINCIAN PEMBAYARAN

            $table->date('tanggal_pembayaran')
                ->index();

            $table->decimal('nominal_pembayaran', 18, 2);

            $table->string('nomor_referensi', 150)
                ->nullable();

            $table->text('keterangan')
                ->nullable();


            // PENGGUNA PENCATAT

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();


            // WAKTU PENCATATAN

            $table->timestamps();


            // INDEX RIWAYAT PEMBAYARAN

            $table->index([
                'hutang_id',
                'tanggal_pembayaran',
            ]);

        });
    }


    public function down(): void
    {
        Schema::dropIfExists('pembukuan_hutang_pembayaran');
    }
};