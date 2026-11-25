
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('client_individuals', function (Blueprint $table) {
            $table->id();

            // A. Identitas Pribadi
            $table->string('nama');
            $table->string('tempat_lahir')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->string('warga_negara')->default('Indonesia');
            $table->string('pekerjaan')->nullable();

            // B. Alamat
            $table->string('province_id', 2)->nullable();

$table->foreign('province_id')
    ->references('id')
    ->on('provinces')
    ->nullOnDelete();

            $table->foreignId('regency_id')
                ->nullable()
                ->constrained('regencies')
                ->nullOnDelete();

            $table->foreignId('district_id')
                ->nullable()
                ->constrained('districts')
                ->nullOnDelete();

            $table->foreignId('village_id')
                ->nullable()
                ->constrained('villages')
                ->nullOnDelete();

            $table->text('jalan')->nullable();
            $table->string('rt', 3)->nullable();
            $table->string('rw', 3)->nullable();
            $table->string('kode_pos', 10)->nullable();

            // C. Dokumen Identitas
            $table->string('nik', 16)->nullable();
            $table->string('npwp', 20)->nullable();

            // D. Informasi Kontak
            $table->string('email')->nullable();
            $table->string('no_hp', 25)->nullable();

            // E. Upload Dokumen
            $table->string('dokumen_path')->nullable();

            $table->timestamps();

            $table->index('nama');
            $table->index('nik');
            $table->index('npwp');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('client_individuals');
    }
};
