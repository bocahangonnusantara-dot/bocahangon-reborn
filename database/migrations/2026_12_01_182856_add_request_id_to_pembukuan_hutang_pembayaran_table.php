
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        /* =========================================
           VALIDASI DATA PEMBAYARAN LAMA
        ========================================= */

        if (
            DB::table('pembukuan_hutang_pembayaran')
                ->exists()
        ) {

            throw new \RuntimeException(
                'Migrasi dihentikan karena sudah terdapat data pembayaran hutang.'
            );

        }


        /* =========================================
           IDENTITAS REQUEST PEMBAYARAN
        ========================================= */

        Schema::table(
            'pembukuan_hutang_pembayaran',
            function (Blueprint $table) {

                $table->uuid('request_id')
                    ->after('hutang_id');

                $table->char('request_hash', 64)
                    ->after('request_id');


                /* =================================
                   PENCEGAHAN PEMBAYARAN GANDA
                ================================= */

                $table->unique(
                    'request_id',
                    'hutang_pembayaran_request_id_unique'
                );

            }
        );

    }


    public function down(): void
    {
        Schema::table(
            'pembukuan_hutang_pembayaran',
            function (Blueprint $table) {

                $table->dropUnique(
                    'hutang_pembayaran_request_id_unique'
                );

                $table->dropColumn([
                    'request_id',
                    'request_hash',
                ]);

            }
        );

    }
};
