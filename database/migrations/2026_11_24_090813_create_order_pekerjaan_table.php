<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_pekerjaan', function (Blueprint $table) {

            $table->id();

            // POIN 1 - REFERENSI ESTIMASI BIAYA

            $table->foreignId('estimasi_biaya_id')
                ->nullable()
                ->unique()
                ->constrained('estimasi_biaya')
                ->restrictOnDelete();


            // POIN 2 - INFORMASI ORDER

            $table->string('nomor_order')->unique();
            $table->date('tanggal_order');
            $table->string('dibuat_oleh')->nullable();


            // POIN 3 - IDENTITAS KLIEN

            $table->string('sumber_klien', 20);
            $table->string('jenis_klien', 30);
            $table->unsignedBigInteger('klien_id')->nullable();

            $table->string('nama_klien')->nullable();
            $table->string('kontak_klien')->nullable();
            $table->string('email_klien')->nullable();
            $table->text('alamat_klien')->nullable();


            // POIN 4 - RINGKASAN BIAYA ORDER

            $table->decimal('subtotal_layanan', 18, 2)
                ->default(0);

            $table->decimal('subtotal_pph', 18, 2)
                ->default(0);

            $table->decimal('subtotal_bphtb', 18, 2)
                ->default(0);

            $table->decimal('total_biaya', 18, 2)
                ->default(0);


            // POIN 5 - STATUS ORDER

            $table->string('status', 30)
                ->default('baru');


            // POIN 6 - CATATAN ORDER

            $table->text('catatan')->nullable();


            // WAKTU PENCATATAN DAN ARSIP

            $table->timestamps();
            $table->softDeletes();


            // INDEX PENCARIAN DAN FILTER

            $table->index('tanggal_order');
            $table->index('status');
            $table->index('nama_klien');

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_pekerjaan');
    }
};