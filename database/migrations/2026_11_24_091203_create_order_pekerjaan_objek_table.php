<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_pekerjaan_objek', function (Blueprint $table) {

            $table->id();


            // RELASI DENGAN ORDER PEKERJAAN

            $table->foreignId('order_pekerjaan_id')
                ->constrained('order_pekerjaan')
                ->cascadeOnDelete();


            // IDENTITAS OBJEK

            $table->string('objek_uuid', 100);


            // DATA OBJEK

            $table->string('alas_hak');
            $table->string('nomor');
            $table->string('pemegang_hak')->nullable();

            $table->decimal('luas_tanah', 15, 2)->default(0);
            $table->decimal('luas_bangunan', 15, 2)->default(0);

            $table->decimal('njop', 18, 2)->default(0);
            $table->decimal('nilai_transaksi', 18, 2)->default(0);


            // LOKASI OBJEK

            $table->text('lokasi')->nullable();

            $table->string('provinsi_id', 30)->nullable();
            $table->string('provinsi_nama')->nullable();

            $table->string('kabupaten_id', 30)->nullable();
            $table->string('kabupaten_nama')->nullable();

            $table->string('kecamatan_id', 30)->nullable();
            $table->string('kecamatan_nama')->nullable();

            $table->string('kelurahan_id', 30)->nullable();
            $table->string('kelurahan_nama')->nullable();


            // URUTAN OBJEK

            $table->unsignedInteger('urutan')->default(0);


            // WAKTU PENCATATAN

            $table->timestamps();


            // IDENTITAS UNIK OBJEK DALAM SATU ORDER

            $table->unique(
                ['order_pekerjaan_id', 'objek_uuid'],
                'order_objek_uuid_unique'
            );

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_pekerjaan_objek');
    }
};