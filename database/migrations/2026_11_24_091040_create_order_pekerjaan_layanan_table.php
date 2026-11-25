<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_pekerjaan_layanan', function (Blueprint $table) {

            $table->id();


            // RELASI DENGAN ORDER PEKERJAAN

            $table->foreignId('order_pekerjaan_id')
                ->constrained('order_pekerjaan')
                ->cascadeOnDelete();


            // DATA LAYANAN

            $table->unsignedBigInteger('layanan_id');

            $table->string('layanan_utama')->nullable();

            $table->text('uraian_layanan');


            // URUTAN LAYANAN

            $table->unsignedInteger('urutan')->default(0);


            // WAKTU PENCATATAN

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_pekerjaan_layanan');
    }
};