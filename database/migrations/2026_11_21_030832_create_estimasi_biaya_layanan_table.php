<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('estimasi_biaya_layanan', function (Blueprint $table) {
            $table->id();

            $table->foreignId('estimasi_biaya_id')
                ->constrained('estimasi_biaya')
                ->cascadeOnDelete();

            $table->unsignedBigInteger('layanan_id');
            $table->string('layanan_utama')->nullable();
            $table->text('uraian_layanan');

            $table->unsignedInteger('urutan')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('estimasi_biaya_layanan');
    }
};