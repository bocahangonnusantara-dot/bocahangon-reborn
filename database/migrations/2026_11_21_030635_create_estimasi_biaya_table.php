<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('estimasi_biaya', function (Blueprint $table) {
            $table->id();

            // POIN 1 - INFORMASI ESTIMASI
            $table->string('nomor_estimasi')->unique();
            $table->date('tanggal_estimasi');
            $table->string('dibuat_oleh')->nullable();

            // POIN 2 - IDENTITAS KLIEN
            $table->string('sumber_klien', 20);
            $table->string('jenis_klien', 30);
            $table->unsignedBigInteger('klien_id')->nullable();

            $table->string('nama_klien')->nullable();
            $table->string('kontak_klien')->nullable();
            $table->string('email_klien')->nullable();
            $table->text('alamat_klien')->nullable();

            // POIN 6 - RINGKASAN ESTIMASI
            $table->decimal('subtotal_layanan', 18, 2)->default(0);
            $table->decimal('subtotal_pph', 18, 2)->default(0);
            $table->decimal('subtotal_bphtb', 18, 2)->default(0);
            $table->decimal('total_estimasi', 18, 2)->default(0);

            // STATUS ESTIMASI
            $table->string('status', 30)
                ->default('menunggu_konfirmasi');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('estimasi_biaya');
    }
};