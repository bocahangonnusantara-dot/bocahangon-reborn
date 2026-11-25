<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('notary_ppat_profiles', function (Blueprint $table) {

            $table->string('ppat_status_sumpah', 20)
                ->nullable();

            $table->string('ppat_nomor_ba_sumpah')
                ->nullable();

            $table->date('ppat_tanggal_sumpah')
                ->nullable();

            $table->string('ppat_pejabat_sumpah')
                ->nullable();

            $table->string('ppat_tempat_sumpah')
                ->nullable();

            $table->string('ppat_file_ba_sumpah')
                ->nullable();

        });
    }

    public function down(): void
    {
        Schema::table('notary_ppat_profiles', function (Blueprint $table) {

            $table->dropColumn([
                'ppat_status_sumpah',
                'ppat_nomor_ba_sumpah',
                'ppat_tanggal_sumpah',
                'ppat_pejabat_sumpah',
                'ppat_tempat_sumpah',
                'ppat_file_ba_sumpah',
            ]);

        });
    }
};