<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('estimasi_biaya_rincian', function (Blueprint $table) {
            $table->id();

            $table->foreignId('estimasi_biaya_id')
                ->constrained('estimasi_biaya')
                ->cascadeOnDelete();

            $table->unsignedBigInteger('layanan_id');

            // Hubungan dengan objek, jika diperlukan
            $table->string('objek_uuid', 100)->nullable();

            $table->text('uraian_layanan');

            // nominal, njop, transaksi, luas
            $table->string('dasar_perhitungan', 30);

            $table->decimal('persentase', 10, 4)->nullable();
            $table->decimal('tarif_per_m2', 18, 2)->nullable();
            $table->decimal('nominal_manual', 18, 2)->nullable();

            $table->text('rumus')->nullable();
            $table->decimal('jumlah', 18, 2)->default(0);

            $table->unsignedInteger('urutan')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('estimasi_biaya_rincian');
    }
};