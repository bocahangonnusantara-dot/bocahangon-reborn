
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invoice_objek', function (Blueprint $table) {

            // RELASI INVOICE

            $table->foreignId('invoice_id')
                ->constrained('invoice')
                ->cascadeOnDelete();


            // IDENTITAS OBJEK

            $table->string('objek_uuid', 100);


            // DATA OBJEK

            $table->string('alas_hak');
            $table->string('nomor');
            $table->string('pemegang_hak')->nullable();

            $table->decimal('luas_tanah', 15, 2)->default(0);
            $table->decimal('luas_bangunan', 15, 2)->default(0);

            $table->decimal('njop', 18, 2)->default(0);
            $table->decimal('nilai_transaksi', 18, 2)->default(0);


            // LOKASI OBJEK

            $table->text('lokasi')->nullable();

            $table->string('provinsi_id', 30)->nullable();
            $table->string('provinsi_nama')->nullable();

            $table->string('kabupaten_id', 30)->nullable();
            $table->string('kabupaten_nama')->nullable();

            $table->string('kecamatan_id', 30)->nullable();
            $table->string('kecamatan_nama')->nullable();

            $table->string('kelurahan_id', 30)->nullable();
            $table->string('kelurahan_nama')->nullable();


            // URUTAN OBJEK

            $table->unsignedInteger('urutan')->default(0);


            // IDENTITAS UNIK OBJEK DALAM INVOICE

            $table->unique(
                ['invoice_id', 'objek_uuid'],
                'invoice_objek_uuid_unique'
            );

        });
    }

    public function down(): void
    {
        Schema::table('invoice_objek', function (Blueprint $table) {

            $table->dropUnique('invoice_objek_uuid_unique');

            $table->dropForeign(['invoice_id']);

            $table->dropColumn([

                'invoice_id',
                'objek_uuid',
                'alas_hak',
                'nomor',
                'pemegang_hak',
                'luas_tanah',
                'luas_bangunan',
                'njop',
                'nilai_transaksi',
                'lokasi',
                'provinsi_id',
                'provinsi_nama',
                'kabupaten_id',
                'kabupaten_nama',
                'kecamatan_id',
                'kecamatan_nama',
                'kelurahan_id',
                'kelurahan_nama',
                'urutan',

            ]);

        });
    }
};
