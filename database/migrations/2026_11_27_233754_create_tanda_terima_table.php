<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tanda_terima', function (Blueprint $table) {

            $table->id();

            // RELASI ORDER PEKERJAAN (OPSIONAL)
$table->foreignId('order_pekerjaan_id')
    ->nullable()
    ->constrained('order_pekerjaan')
    ->restrictOnDelete();

            // IDENTITAS TANDA TERIMA
            $table->uuid('request_id')->unique();

            $table->string('nomor_tanda_terima')->unique();

            $table->date('tanggal_tanda_terima')->index();

            // IDENTITAS KLIEN
            $table->string('nama_klien')->index();

            $table->string('kontak_klien')->nullable();

            $table->text('alamat_klien')->nullable();

            // PIHAK YANG MENYERAHKAN DAN MENERIMA
            $table->string('diserahkan_oleh');

            $table->string('diterima_oleh');

            // KETERANGAN
            $table->text('keterangan')->nullable();

            // PENGGUNA PEMBUAT TANDA TERIMA
            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamps();

            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tanda_terima');
    }
};