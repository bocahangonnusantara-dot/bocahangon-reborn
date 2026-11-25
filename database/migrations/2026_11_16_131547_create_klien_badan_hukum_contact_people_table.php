
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('klien_badan_hukum_contact_persons', function (Blueprint $table) {
            $table->id();

            // Relasi ke badan hukum
            $table->foreignId('klien_badan_hukum_id')
                ->constrained('klien_badan_hukums')
                ->cascadeOnDelete();

            // Identitas Contact Person
            $table->string('nama');
            $table->string('tempat_lahir')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->string('warga_negara')->nullable();
            $table->string('pekerjaan')->nullable();

            // Alamat Contact Person
            $table->string('province_id')->nullable();
            $table->string('regency_id')->nullable();
            $table->string('district_id')->nullable();
            $table->string('village_id')->nullable();
            $table->text('jalan')->nullable();
            $table->string('rt', 3)->nullable();
            $table->string('rw', 3)->nullable();
            $table->string('kode_pos', 10)->nullable();

            // Administrasi dan kontak
            $table->string('nik', 16)->nullable();
            $table->string('npwp', 20)->nullable();
            $table->string('email')->nullable();
            $table->string('no_hp', 20)->nullable();

            // Paspor
            $table->string('passport_nomor')->nullable();
            $table->string('passport_negara')->nullable();
            $table->date('passport_berlaku')->nullable();

            // KITAS
            $table->string('kitas_nomor')->nullable();
            $table->string('kitas_negara')->nullable();
            $table->date('kitas_berlaku')->nullable();

            // Dokumen identitas
            $table->string('dokumen_path')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('klien_badan_hukum_contact_persons');
    }
};
