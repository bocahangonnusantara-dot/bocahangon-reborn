<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembukuan_transaksi', function (Blueprint $table) {
            $table->id();

            $table->string('nomor_transaksi', 50)->unique();

            $table->uuid('request_id')->nullable()->unique();
            $table->char('request_hash', 64)->nullable();

            $table->string('jenis_transaksi', 40)->index();

            $table->enum('sumber_pencatatan', [
                'manual',
                'otomatis'
            ])->default('manual')->index();

            $table->string('sumber_modul', 100)->nullable();
            $table->unsignedBigInteger('sumber_id')->nullable();
            $table->string('sumber_kunci', 191)->nullable()->unique();

            $table->date('tanggal_transaksi')->index();

            $table->string('nama_pihak', 255)->nullable();
            $table->text('uraian');
            $table->string('nomor_referensi', 150)->nullable();

            $table->decimal('total_nominal', 18, 2);

            $table->text('keterangan')->nullable();

            $table->enum('status', [
                'aktif',
                'dibalik'
            ])->default('aktif')->index();

            $table->foreignId('transaksi_asal_id')
                ->nullable()
                ->constrained('pembukuan_transaksi')
                ->restrictOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamps();

            $table->index(
                ['sumber_modul', 'sumber_id'],
                'idx_transaksi_sumber'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembukuan_transaksi');
    }
};