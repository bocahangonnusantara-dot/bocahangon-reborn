<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tanda_terima_dokumen', function (Blueprint $table) {

            $table->id();

            // RELASI TANDA TERIMA
            $table->foreignId('tanda_terima_id')
                ->constrained('tanda_terima')
                ->restrictOnDelete();

            // IDENTITAS DOKUMEN
            $table->string('nama_dokumen');

            $table->string('nomor_dokumen')->nullable();

            $table->string('atas_nama')->nullable();

            // ASLI, FOTOKOPI, DAN LAINNYA
            $table->string('jenis_dokumen', 50);

            // JUMLAH DAN SATUAN
            $table->unsignedInteger('jumlah')->default(1);

            $table->string('satuan', 50);

            // KETERANGAN DOKUMEN
            $table->text('keterangan')->nullable();

            // URUTAN TAMPILAN
            $table->unsignedInteger('urutan')->default(1);

            $table->timestamps();

            $table->softDeletes();

            // INDEX RINCIAN DOKUMEN
            $table->index([
                'tanda_terima_id',
                'urutan'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tanda_terima_dokumen');
    }
};