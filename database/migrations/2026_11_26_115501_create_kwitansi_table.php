<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kwitansi', function (Blueprint $table) {

            $table->id();

            // 01. Referensi Invoice
            $table->foreignId('invoice_id')
                ->constrained('invoice')
                ->restrictOnDelete();

            // 02. Identitas Kwitansi
            $table->string('nomor_kwitansi')->unique();

            $table->date('tanggal_kwitansi');

            $table->string('dibuat_oleh')->nullable();

            // 03. Identitas Klien dan Pembayar
            $table->string('nama_klien');

            $table->string('diterima_dari');

            // 04. Data Pembayaran
            $table->decimal('jumlah_pembayaran', 18, 2);

            $table->string('metode_pembayaran', 30);

            $table->text('keterangan')->nullable();

            // 05. Riwayat Data
            $table->timestamps();

            $table->softDeletes();

            // 06. Index Pencarian
            $table->index('tanggal_kwitansi');

            $table->index('nama_klien');

            $table->index('metode_pembayaran');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kwitansi');
    }
};