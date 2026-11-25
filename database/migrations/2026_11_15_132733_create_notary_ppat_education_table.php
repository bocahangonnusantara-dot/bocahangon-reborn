
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    if (Schema::hasTable('notary_ppat_educations')) {
        return;
    }

    Schema::create('notary_ppat_educations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('notary_ppat_profile_id')
                ->constrained('notary_ppat_profiles')
                ->cascadeOnDelete();

            $table->string('jenjang', 30);
            $table->string('institusi');
            $table->string('fakultas')->nullable();
            $table->string('jurusan')->nullable();
            $table->string('gelar')->nullable();

            $table->unsignedSmallInteger('tahun_masuk')->nullable();
            $table->unsignedSmallInteger('tahun_lulus')->nullable();

            $table->string('nomor_ijazah')->nullable();
            $table->date('tanggal_ijazah')->nullable();

            $table->foreignId('province_id')->nullable()
                ->constrained('provinces')
                ->nullOnDelete();

            $table->foreignId('regency_id')->nullable()
                ->constrained('regencies')
                ->nullOnDelete();

            $table->string('file_ijazah')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notary_ppat_educations');
    }
};
