
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();

            // IDENTITAS
            $table->string('nama');
            $table->string('tempat_lahir')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->string('kewarganegaraan', 10)->default('WNI');
            $table->string('pekerjaan')->nullable();
            $table->string('nik', 16)->nullable()->unique();
            $table->string('npwp', 16)->nullable();

            // ALAMAT
            $table->unsignedBigInteger('province_id')->nullable();
            $table->unsignedBigInteger('regency_id')->nullable();
            $table->unsignedBigInteger('district_id')->nullable();
            $table->unsignedBigInteger('village_id')->nullable();

            $table->text('jalan')->nullable();
            $table->string('rt', 3)->nullable();
            $table->string('rw', 3)->nullable();
            $table->string('kode_pos', 5)->nullable();

            // KONTAK
            $table->string('no_hp', 25)->nullable();
            $table->string('email')->nullable();

            // KEPEGAWAIAN
            $table->string('jabatan')->nullable();
            $table->date('tanggal_masuk')->nullable();
            $table->date('tanggal_keluar')->nullable();
            $table->string('status', 20)->default('Aktif');
            $table->text('keterangan')->nullable();

            // DOKUMEN
            $table->string('foto')->nullable();
            $table->string('file_cv')->nullable();
            $table->string('file_ktp')->nullable();
            $table->string('file_npwp')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'jabatan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
