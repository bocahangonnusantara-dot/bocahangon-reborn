
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('notary_ppat_profiles', function (Blueprint $table) {

            $table->date('notaris_mulai_jabatan')->nullable();
            $table->date('notaris_akhir_jabatan')->nullable();

            $table->string('notaris_status_jabatan', 50)->nullable();

            $table->string('notaris_ada_perpanjangan', 10)
                ->default('tidak');

            $table->string('notaris_nomor_sk_perpanjangan')
                ->nullable();

            $table->date('notaris_tanggal_sk_perpanjangan')
                ->nullable();

            $table->string('notaris_penerbit_sk_perpanjangan')
                ->nullable();

            $table->date('notaris_akhir_perpanjangan')
                ->nullable();

            $table->string('notaris_file_sk_perpanjangan')
                ->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('notary_ppat_profiles', function (Blueprint $table) {
            $table->dropColumn([
                'notaris_mulai_jabatan',
                'notaris_akhir_jabatan',
                'notaris_status_jabatan',
                'notaris_ada_perpanjangan',
                'notaris_nomor_sk_perpanjangan',
                'notaris_tanggal_sk_perpanjangan',
                'notaris_penerbit_sk_perpanjangan',
                'notaris_akhir_perpanjangan',
                'notaris_file_sk_perpanjangan',
            ]);
        });
    }
};
