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
        Schema::create('invoice', function (Blueprint $table) {

            $table->id();


            /* =========================================
               REFERENSI ORDER PEKERJAAN
            ========================================= */

            $table->foreignId('order_pekerjaan_id')
                ->unique()
                ->constrained('order_pekerjaan')
                ->restrictOnDelete();


            /* =========================================
               INFORMASI INVOICE
            ========================================= */

            $table->string('nomor_invoice')
                ->unique();

            $table->date('tanggal_invoice');

            $table->string('dibuat_oleh')
                ->nullable();


            /* =========================================
               IDENTITAS KLIEN
            ========================================= */

            $table->string('nama_klien');

            $table->string('kontak_klien')
                ->nullable();

            $table->string('email_klien')
                ->nullable();

            $table->text('alamat_klien')
                ->nullable();


            /* =========================================
               KETERANGAN INVOICE
            ========================================= */

            $table->text('keterangan')
                ->nullable();


            /* =========================================
               RINGKASAN TAGIHAN
            ========================================= */

            $table->decimal('subtotal_layanan', 18, 2)
                ->default(0);

            $table->decimal('subtotal_pph', 18, 2)
                ->default(0);

            $table->decimal('subtotal_bphtb', 18, 2)
                ->default(0);

            $table->decimal('total_tagihan', 18, 2)
                ->default(0);


            /* =========================================
               PEMBAYARAN INVOICE
            ========================================= */

            $table->decimal('total_dibayar', 18, 2)
                ->default(0);

            $table->decimal('sisa_tagihan', 18, 2)
                ->default(0);

            $table->string('status', 30)
                ->default('belum_dibayar');


            /* =========================================
               TIMESTAMP DAN ARSIP
            ========================================= */

            $table->timestamps();

            $table->softDeletes();


            /* =========================================
               INDEX DATABASE
            ========================================= */

            $table->index('tanggal_invoice');

            $table->index('nama_klien');

            $table->index('status');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoice');
    }
};