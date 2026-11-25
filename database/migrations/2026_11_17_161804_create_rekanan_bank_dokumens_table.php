
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rekanan_bank_dokumens', function (Blueprint $table) {
            $table->id();

            // Relasi ke Rekanan Bank/Lembaga Keuangan
            $table->foreignId('rekanan_bank_id')
                ->constrained('rekanan_banks')
                ->cascadeOnDelete();

            // Jenis dokumen
            $table->enum('jenis_dokumen', [
                'akta_pendirian',
                'sk_pendirian',
                'akta_perubahan',
                'sk_perubahan',
                'sp_pemberitahuan',
            ]);

            // Informasi dokumen
            $table->string('nomor')->nullable();
            $table->date('tanggal')->nullable();

            // Khusus akta notaris
            $table->string('nama_notaris')->nullable();
            $table->string('wilayah_kerja')->nullable();

            // Lokasi file yang diunggah
            $table->string('file_path')->nullable();

            $table->timestamps();

            $table->index([
                'rekanan_bank_id',
                'jenis_dokumen',
            ], 'rbd_bank_jenis_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rekanan_bank_dokumens');
    }
};
