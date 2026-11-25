<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('notary_ppat_profiles', function (Blueprint $table) {
            $table->string('notaris_nomor_ba_sumpah')->nullable();
            $table->date('notaris_tanggal_sumpah')->nullable();
            $table->string('notaris_pejabat_sumpah')->nullable();
            $table->string('notaris_tempat_sumpah')->nullable();
            $table->string('notaris_file_ba_sumpah')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('notary_ppat_profiles', function (Blueprint $table) {
            $table->dropColumn([
                'notaris_nomor_ba_sumpah',
                'notaris_tanggal_sumpah',
                'notaris_pejabat_sumpah',
                'notaris_tempat_sumpah',
                'notaris_file_ba_sumpah',
            ]);
        });
    }
};
