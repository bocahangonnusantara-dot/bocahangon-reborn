<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tanda_terima', function (Blueprint $table) {

            // SUMBER IDENTITAS KLIEN

            $table->string('sumber_klien', 20)
                ->default('manual')
                ->after('tanggal_tanda_terima');


            // JENIS KLIEN

            $table->string('jenis_klien', 30)
                ->nullable()
                ->after('sumber_klien');


            // REFERENSI KLIEN TERDAFTAR

            $table->unsignedBigInteger('klien_id')
                ->nullable()
                ->after('jenis_klien');


            // INDEX REFERENSI KLIEN

            $table->index(
                ['jenis_klien', 'klien_id'],
                'tt_jenis_klien_id_index'
            );

        });
    }

    public function down(): void
    {
        Schema::table('tanda_terima', function (Blueprint $table) {

            $table->dropIndex(
                'tt_jenis_klien_id_index'
            );

            $table->dropColumn([
                'sumber_klien',
                'jenis_klien',
                'klien_id',
            ]);

        });
    }
};