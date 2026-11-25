
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('klien_badan_hukum_dokumens', function (Blueprint $table) {
            $table->id();

            // Relasi ke klien badan hukum
            $table->foreignId('klien_badan_hukum_id')
                ->constrained('klien_badan_hukums')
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
                'klien_badan_hukum_id',
                'jenis_dokumen',
            ], 'kbhd_klien_jenis_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('klien_badan_hukum_dokumens');
    }
};
