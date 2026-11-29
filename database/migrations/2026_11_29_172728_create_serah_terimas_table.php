<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('serah_terima', function (Blueprint $table) {

            $table->id();

            $table->foreignId('order_pekerjaan_id')
                ->nullable()
                ->constrained('order_pekerjaan')
                ->restrictOnDelete();

            $table->uuid('request_id')->unique();

            $table->string('nomor_serah_terima')->unique();

            $table->date('tanggal_serah_terima')->index();

            $table->string('sumber_klien', 20)
                ->default('manual');

            $table->string('jenis_klien', 30)
                ->nullable();

            $table->unsignedBigInteger('klien_id')
                ->nullable();

            $table->string('nama_klien')->index();

            $table->string('kontak_klien')->nullable();

            $table->text('alamat_klien')->nullable();

            $table->string('diserahkan_oleh');

            $table->string('diterima_oleh');

            $table->text('keterangan')->nullable();

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamps();

            $table->softDeletes();

            $table->index(['jenis_klien', 'klien_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('serah_terima');
    }
};