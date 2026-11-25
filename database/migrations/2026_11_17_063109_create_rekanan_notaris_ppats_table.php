<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rekanan_notaris_ppats', function (Blueprint $table) {
            $table->id();

            // 01. Identitas
            $table->string('nama');

            // 02. Wilayah Kerja
            $table->string('wilayah_province_id')->nullable();
            $table->string('wilayah_regency_id')->nullable();

            // 03. SK Notaris
            $table->string('sk_notaris_nomor')->nullable();
            $table->date('sk_notaris_tanggal')->nullable();

            // 04. SK PPAT
            $table->string('sk_ppat_nomor')->nullable();
            $table->date('sk_ppat_tanggal')->nullable();

            // 05. Alamat
            $table->string('province_id')->nullable();
            $table->string('regency_id')->nullable();
            $table->string('district_id')->nullable();
            $table->string('village_id')->nullable();

            $table->text('jalan')->nullable();
            $table->string('rt', 3)->nullable();
            $table->string('rw', 3)->nullable();
            $table->string('kode_pos', 10)->nullable();

            // 06. Kontak
            $table->string('no_telp', 30)->nullable();
            $table->string('email')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rekanan_notaris_ppats');
    }
};
