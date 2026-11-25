<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_pekerjaan_pajak', function (Blueprint $table) {

            $table->id();


            // RELASI DENGAN ORDER PEKERJAAN

            $table->foreignId('order_pekerjaan_id')
                ->constrained('order_pekerjaan')
                ->cascadeOnDelete();


            // HUBUNGAN DENGAN OBJEK

            $table->string('objek_uuid', 100);


            // JENIS PAJAK

            $table->string('jenis_pajak', 20);

            $table->string('jenis_layanan_pajak', 30)
                ->nullable();


            // DASAR PERHITUNGAN PAJAK

            $table->decimal('dasar_pengenaan', 18, 2)
                ->default(0);

            $table->decimal('tarif', 10, 4)
                ->default(0);

            $table->decimal('npoptkp', 18, 2)
                ->default(0);

            $table->decimal('nilai_kena_pajak', 18, 2)
                ->default(0);


            // RIWAYAT PEROLEHAN HAK

            $table->string('pernah_memperoleh_hak', 20)
                ->nullable();


            // PARAMETER APHB

            $table->unsignedInteger('jumlah_ahli_waris')
                ->nullable();

            $table->unsignedInteger('jumlah_penerima_hak')
                ->nullable();

            $table->unsignedInteger('sisa_ahli_waris')
                ->nullable();


            // HASIL PERHITUNGAN PAJAK

            $table->decimal('jumlah', 18, 2)
                ->default(0);


            // WAKTU PENCATATAN

            $table->timestamps();


            // IDENTITAS UNIK KOMPONEN PAJAK

            $table->unique(
                [
                    'order_pekerjaan_id',
                    'objek_uuid',
                    'jenis_pajak',
                    'jenis_layanan_pajak'
                ],
                'order_pajak_unique'
            );

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_pekerjaan_pajak');
    }
};