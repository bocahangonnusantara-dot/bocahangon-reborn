<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_pekerjaan_rincian', function (Blueprint $table) {

            $table->id();


            // RELASI DENGAN ORDER PEKERJAAN

            $table->foreignId('order_pekerjaan_id')
                ->constrained('order_pekerjaan')
                ->cascadeOnDelete();


            // DATA LAYANAN

            $table->unsignedBigInteger('layanan_id');


            // HUBUNGAN DENGAN OBJEK

            $table->string('objek_uuid', 100)->nullable();


            // URAIAN PEKERJAAN

            $table->text('uraian_layanan');


            // DASAR PERHITUNGAN BIAYA

            $table->string('dasar_perhitungan', 30);

            $table->decimal('persentase', 10, 4)->nullable();

            $table->decimal('tarif_per_m2', 18, 2)->nullable();

            $table->decimal('nominal_manual', 18, 2)->nullable();


            // RUMUS DAN HASIL PERHITUNGAN

            $table->text('rumus')->nullable();

            $table->decimal('jumlah', 18, 2)->default(0);


            // URUTAN RINCIAN

            $table->unsignedInteger('urutan')->default(0);


            // WAKTU PENCATATAN

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_pekerjaan_rincian');
    }
};