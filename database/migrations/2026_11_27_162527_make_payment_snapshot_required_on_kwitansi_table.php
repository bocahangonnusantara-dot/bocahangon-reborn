<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // VALIDASI KELENGKAPAN SNAPSHOT

        $snapshotBelumLengkap = DB::table('kwitansi')
            ->where(function ($query) {

                $query
                    ->whereNull('tagihan_sebelum_pembayaran')
                    ->orWhereNull('sisa_tagihan_saat_kwitansi')
                    ->orWhereNull('status_invoice_saat_kwitansi');

            })
            ->exists();

        if ($snapshotBelumLengkap) {
            throw new \RuntimeException(
                'Migration dibatalkan karena masih terdapat snapshot pembayaran Kwitansi yang belum lengkap.'
            );
        }

        // WAJIBKAN KOLOM SNAPSHOT

        Schema::table('kwitansi', function (Blueprint $table) {

            $table->decimal('tagihan_sebelum_pembayaran', 18, 2)
                ->nullable(false)
                ->change();

            $table->decimal('sisa_tagihan_saat_kwitansi', 18, 2)
                ->nullable(false)
                ->change();

            $table->string('status_invoice_saat_kwitansi', 30)
                ->nullable(false)
                ->change();

        });
    }

    public function down(): void
    {
        Schema::table('kwitansi', function (Blueprint $table) {

            $table->decimal('tagihan_sebelum_pembayaran', 18, 2)
                ->nullable()
                ->change();

            $table->decimal('sisa_tagihan_saat_kwitansi', 18, 2)
                ->nullable()
                ->change();

            $table->string('status_invoice_saat_kwitansi', 30)
                ->nullable()
                ->change();

        });
    }
};