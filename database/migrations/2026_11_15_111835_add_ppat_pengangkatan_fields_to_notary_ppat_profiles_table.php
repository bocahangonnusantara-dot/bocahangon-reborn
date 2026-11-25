<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('notary_ppat_profiles', function (Blueprint $table) {
            $table->string('ppat_status_pengangkatan', 20)
                ->default('belum');

            $table->string('ppat_nomor_sk')->nullable();
            $table->date('ppat_tanggal_sk')->nullable();
            $table->string('ppat_penerbit_sk')->nullable();

            $table->string('ppat_province_id', 20)->nullable();
            $table->string('ppat_regency_id', 20)->nullable();

            $table->date('ppat_mulai_jabatan')->nullable();
            $table->string('ppat_file_sk')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('notary_ppat_profiles', function (Blueprint $table) {
            $table->dropColumn([
                'ppat_status_pengangkatan',
                'ppat_nomor_sk',
                'ppat_tanggal_sk',
                'ppat_penerbit_sk',
                'ppat_province_id',
                'ppat_regency_id',
                'ppat_mulai_jabatan',
                'ppat_file_sk',
            ]);
        });
    }
};