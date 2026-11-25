
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('notary_ppat_profiles', function (Blueprint $table) {

            $table->string('notaris_memiliki_npak', 10)
                ->default('tidak');

            $table->string('notaris_npak_nomor_sk')
                ->nullable();

            $table->date('notaris_npak_tanggal_sk')
                ->nullable();

            $table->string('notaris_npak_penerbit_sk')
                ->nullable();

            $table->string('notaris_npak_status', 20)
                ->nullable();

            $table->string('notaris_npak_file_sk')
                ->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('notary_ppat_profiles', function (Blueprint $table) {

            $table->dropColumn([
                'notaris_memiliki_npak',
                'notaris_npak_nomor_sk',
                'notaris_npak_tanggal_sk',
                'notaris_npak_penerbit_sk',
                'notaris_npak_status',
                'notaris_npak_file_sk',
            ]);
        });
    }
};
