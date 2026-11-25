<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    
public function up(): void
{
    Schema::create('klien_badan_hukum_akta_perubahans', function (Blueprint $table) {
        $table->id();

        $table->foreignId('klien_badan_hukum_id')
            ->constrained('klien_badan_hukums')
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
    Schema::dropIfExists(
        'klien_badan_hukum_akta_perubahans'
    );
}

};
