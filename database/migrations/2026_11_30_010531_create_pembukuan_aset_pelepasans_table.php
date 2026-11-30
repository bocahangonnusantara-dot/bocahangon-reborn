<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembukuan_aset_pelepasan', function (Blueprint $table) {

            $table->id();


            // RELASI ASET

            $table->foreignId('aset_id')
                ->unique()
                ->constrained('pembukuan_aset')
                ->restrictOnDelete();


            // INFORMASI PELEPASAN

            $table->date('tanggal_pelepasan')
                ->index();

            $table->enum('jenis_pelepasan', [
                'jual',
                'hibah',
                'rusak',
                'hilang',
                'lainnya',
            ])->index();


            // INFORMASI PENJUALAN

            $table->decimal('nilai_penjualan', 20, 2)
                ->nullable();


            // PEMBELI ATAU PENERIMA

            $table->string('nama_penerima', 255)
                ->nullable();


            // ALASAN PELEPASAN

            $table->text('alasan');


            // PENGGUNA

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('nama_pengguna', 255);


            // WAKTU PENCATATAN

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists(
            'pembukuan_aset_pelepasan'
        );
    }
};