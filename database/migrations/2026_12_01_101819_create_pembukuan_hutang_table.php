<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembukuan_hutang', function (Blueprint $table) {

            $table->id();


            // IDENTITAS HUTANG

            $table->string('nomor_hutang', 50)
                ->unique();

            $table->foreignId('akun_id')
                ->constrained('pembukuan_akun')
                ->restrictOnDelete();

            $table->date('tanggal_hutang')
                ->index();


            // IDENTITAS KREDITUR

            $table->string('nama_kreditur', 255)
                ->index();

            $table->string('kontak_kreditur', 100)
                ->nullable();

            $table->text('alamat_kreditur')
                ->nullable();


            // RINCIAN HUTANG

            $table->text('uraian');

            $table->string('nomor_referensi', 150)
                ->nullable();

            $table->date('tanggal_jatuh_tempo')
                ->nullable()
                ->index();

            $table->decimal('nominal_hutang', 18, 2);

            $table->text('keterangan')
                ->nullable();


            // PENGGUNA PENCATAT

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();


            // WAKTU PENCATATAN

            $table->timestamps();

        });
    }


    public function down(): void
    {
        Schema::dropIfExists('pembukuan_hutang');
    }
};