
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notary_ppat_profiles', function (Blueprint $table) {
            $table->id();

            // Relasi pengguna
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // 1. Identitas Pribadi
            $table->string('nama_lengkap')->nullable();
            $table->string('gelar_depan')->nullable();
            $table->string('gelar_belakang')->nullable();
            $table->string('nik', 16)->nullable();
            $table->string('tempat_lahir')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->string('npwp')->nullable();
            $table->string('nomor_telepon')->nullable();
            $table->string('email')->nullable();

            // 2. Alamat Rumah
            $table->string('rumah_province_id')->nullable();
            $table->string('rumah_regency_id')->nullable();
            $table->string('rumah_district_id')->nullable();
            $table->string('rumah_village_id')->nullable();
            $table->text('alamat_rumah')->nullable();
            $table->string('rumah_rt', 3)->nullable();
            $table->string('rumah_rw', 3)->nullable();
            $table->string('rumah_kode_pos', 10)->nullable();

            // 3. Alamat Kantor
            $table->string('kantor_province_id')->nullable();
            $table->string('kantor_regency_id')->nullable();
            $table->string('kantor_district_id')->nullable();
            $table->string('kantor_village_id')->nullable();
            $table->text('alamat_kantor')->nullable();
            $table->string('kantor_rt', 3)->nullable();
            $table->string('kantor_rw', 3)->nullable();
            $table->string('kantor_kode_pos', 10)->nullable();
            $table->string('telepon_kantor')->nullable();
            $table->string('email_kantor')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notary_ppat_profiles');
    }
};
