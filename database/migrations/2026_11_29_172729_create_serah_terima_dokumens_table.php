<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('serah_terima_dokumen', function (Blueprint $table) {

            $table->id();

            $table->foreignId('serah_terima_id')
                ->constrained('serah_terima')
                ->restrictOnDelete();

            $table->foreignId('tanda_terima_dokumen_id')
                ->nullable()
                ->constrained('tanda_terima_dokumen')
                ->restrictOnDelete();

            $table->foreignId('master_dokumen_id')
                ->nullable()
                ->constrained('master_dokumen')
                ->restrictOnDelete();

            $table->string('sumber_dokumen', 30)
                ->index();

            $table->string('nama_dokumen');

            $table->string('nomor_dokumen')->nullable();

            $table->string('atas_nama')->nullable();

            $table->string('jenis_dokumen', 50);

            $table->unsignedInteger('jumlah')->default(1);

            $table->string('satuan', 50);

            $table->text('keterangan')->nullable();

            $table->unsignedInteger('urutan')->default(1);

            $table->timestamps();

            $table->softDeletes();

            $table->index(['serah_terima_id', 'urutan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('serah_terima_dokumen');
    }
};