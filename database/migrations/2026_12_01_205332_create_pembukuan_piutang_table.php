<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembukuan_piutang', function (Blueprint $table) {

            $table->id();

            // 01. IDENTITAS PIUTANG

            $table->string('nomor_piutang', 50)
                ->unique();

            $table->uuid('request_id')
                ->nullable()
                ->unique();

            $table->string('request_hash', 64)
                ->nullable();


            // 02. SUMBER PENCATATAN

            $table->enum('sumber_pencatatan', [
                'manual',
                'otomatis',
            ])
                ->default('manual')
                ->index();

            $table->string('sumber_modul', 100)
                ->nullable();

            $table->unsignedBigInteger('sumber_id')
                ->nullable();

            $table->string('sumber_kunci', 191)
                ->nullable()
                ->unique();

            $table->index(
                ['sumber_modul', 'sumber_id'],
                'idx_piutang_sumber'
            );


            // 03. AKUN DAN TANGGAL PIUTANG

            $table->foreignId('akun_id')
                ->constrained('pembukuan_akun')
                ->restrictOnDelete();

            $table->date('tanggal_piutang')
                ->index();


            // 04. IDENTITAS DEBITUR

            $table->string('nama_debitur', 255)
                ->index();

            $table->string('kontak_debitur', 100)
                ->nullable();

            $table->text('alamat_debitur')
                ->nullable();


            // 05. RINCIAN PIUTANG

            $table->text('uraian');

            $table->string('nomor_referensi', 150)
                ->nullable();

            $table->date('tanggal_jatuh_tempo')
                ->nullable()
                ->index();

            $table->decimal('nominal_piutang', 18, 2);

            $table->text('keterangan')
                ->nullable();


            // 06. PENGGUNA PENCATAT

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();


            // 07. WAKTU PENCATATAN

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembukuan_piutang');
    }
};