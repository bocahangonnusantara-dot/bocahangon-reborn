
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan data SK Pengangkatan Notaris.
     */
    public function up(): void
    {
        Schema::table('notary_ppat_profiles', function (Blueprint $table) {

            // Nomor SK Pengangkatan Notaris
            $table->string('notaris_nomor_sk')->nullable();

            // Tanggal SK Pengangkatan
            $table->date('notaris_tanggal_sk')->nullable();

            // Pejabat / Instansi Penerbit SK
            $table->string('notaris_penerbit_sk')->nullable();

            // Wilayah Jabatan Notaris
            $table->string('notaris_province_id', 20)->nullable();
            $table->string('notaris_regency_id', 20)->nullable();

            // Lokasi penyimpanan dokumen SK
            $table->string('notaris_file_sk')->nullable();

        });
    }

    /**
     * Membatalkan penambahan kolom SK.
     */
    public function down(): void
    {
        Schema::table('notary_ppat_profiles', function (Blueprint $table) {

            $table->dropColumn([
                'notaris_nomor_sk',
                'notaris_tanggal_sk',
                'notaris_penerbit_sk',
                'notaris_province_id',
                'notaris_regency_id',
                'notaris_file_sk',
            ]);

        });
    }
};
