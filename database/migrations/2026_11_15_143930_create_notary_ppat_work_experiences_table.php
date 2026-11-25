<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notary_ppat_work_experiences', function (Blueprint $table) {
            $table->id();

            $table->foreignId('notary_ppat_profile_id')
                ->constrained('notary_ppat_profiles')
                ->cascadeOnDelete();

            $table->string('jenis');
            $table->string('instansi');
            $table->string('jabatan');

            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai')->nullable();

            $table->boolean('masih_bekerja')->default(false);

            $table->unsignedBigInteger('province_id')->nullable();
            $table->unsignedBigInteger('regency_id')->nullable();

            $table->text('uraian')->nullable();
            $table->string('file_pengalaman')->nullable();

            $table->timestamps();

            $table->index(['notary_ppat_profile_id', 'tanggal_mulai']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notary_ppat_work_experiences');
    }
};
