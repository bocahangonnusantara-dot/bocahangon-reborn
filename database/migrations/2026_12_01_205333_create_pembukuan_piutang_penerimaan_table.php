<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembukuan_piutang_penerimaan', function (Blueprint $table) {

            $table->id();


            // 01. RELASI DATA PIUTANG

            $table->foreignId('piutang_id')
                ->constrained('pembukuan_piutang')
                ->restrictOnDelete();


            // 02. IDENTITAS REQUEST

            $table->uuid('request_id');

            $table->char('request_hash', 64);

            $table->unique(
                'request_id',
                'piutang_penerimaan_request_id_unique'
            );


            // 03. RINCIAN PENERIMAAN

            $table->date('tanggal_penerimaan')
                ->index();

            $table->decimal('nominal_penerimaan', 18, 2);

            $table->string('nomor_referensi', 150)
                ->nullable();

            $table->text('keterangan')
                ->nullable();


            // 04. PENGGUNA PENCATAT

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();


            // 05. WAKTU PENCATATAN

            $table->timestamps();


            // 06. INDEX RIWAYAT PENERIMAAN

            $table->index([
                'piutang_id',
                'tanggal_penerimaan',
            ]);

        });
    }

    public function down(): void
    {
        Schema::dropIfExists(
            'pembukuan_piutang_penerimaan'
        );
    }
};