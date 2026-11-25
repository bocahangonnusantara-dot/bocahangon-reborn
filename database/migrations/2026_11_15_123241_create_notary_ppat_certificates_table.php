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
        Schema::create('notary_ppat_certificates', function (Blueprint $table) {

            $table->id();

            // RELASI KE PROFIL NOTARIS & PPAT
            $table->foreignId('notary_ppat_profile_id')
                ->constrained('notary_ppat_profiles')
                ->cascadeOnDelete();

            // 10. SERTIFIKAT KEGIATAN

            // Identitas kegiatan
            $table->string('nama_kegiatan');
            $table->date('tanggal_kegiatan');

            $table->string('penyelenggara')->nullable();
            $table->string('lokasi')->nullable();

            // Wilayah lokasi kegiatan
            $table->string('province_id')->nullable();
            $table->string('regency_id')->nullable();

            // Jenis kegiatan
            $table->string('jenis_kegiatan')->nullable();

            // Poin kegiatan
            $table->decimal('poin_notaris', 10, 2)
                ->default(0);

            $table->decimal('poin_ppat', 10, 2)
                ->default(0);

            // Dokumen sertifikat
            $table->string('file_sertifikat')->nullable();

            // Waktu pencatatan
            $table->timestamps();

            // Index untuk pencarian
            $table->index('tanggal_kegiatan');
            $table->index('jenis_kegiatan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notary_ppat_certificates');
    }
};
