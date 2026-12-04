<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembukuan_jurnal', function (Blueprint $table) {
            $table->id();

            $table->foreignId('transaksi_id')
                ->constrained('pembukuan_transaksi')
                ->restrictOnDelete();

            $table->foreignId('akun_id')
                ->constrained('pembukuan_akun')
                ->restrictOnDelete();

            $table->unsignedInteger('urutan');

            $table->decimal('debit', 18, 2)->default(0);
            $table->decimal('kredit', 18, 2)->default(0);

            $table->text('keterangan')->nullable();

            $table->timestamps();

            $table->unique(
                ['transaksi_id', 'urutan'],
                'jurnal_transaksi_urutan_unique'
            );

            $table->index(['akun_id', 'transaksi_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembukuan_jurnal');
    }
};