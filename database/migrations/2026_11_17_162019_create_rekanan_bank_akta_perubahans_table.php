
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rekanan_bank_akta_perubahans', function (Blueprint $table) {
            $table->id();

            // Relasi ke Rekanan Bank/Lembaga Keuangan
            $table->foreignId('rekanan_bank_id')
                ->constrained('rekanan_banks')
                ->cascadeOnDelete();

            // Akta Perubahan
            $table->string('nomor_akta')->nullable();
            $table->date('tanggal_akta')->nullable();
            $table->string('nama_notaris')->nullable();
            $table->string('province_id')->nullable();
            $table->string('regency_id')->nullable();
            $table->string('akta_file_path')->nullable();

            // SK Perubahan
            $table->string('sk_nomor')->nullable();
            $table->date('sk_tanggal')->nullable();
            $table->string('sk_file_path')->nullable();

            // SP Pemberitahuan
            $table->string('sp_nomor')->nullable();
            $table->date('sp_tanggal')->nullable();
            $table->string('sp_file_path')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rekanan_bank_akta_perubahans');
    }
};
