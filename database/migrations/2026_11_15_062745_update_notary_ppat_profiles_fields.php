
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('notary_ppat_profiles', function (Blueprint $table) {
            $table->dropColumn([
                'jenis_kelamin',
                'agama',
                'status_perkawinan',
            ]);

            $table->string('rumah_rt', 3)->nullable();
            $table->string('rumah_rw', 3)->nullable();
            $table->string('kantor_rt', 3)->nullable();
            $table->string('kantor_rw', 3)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('notary_ppat_profiles', function (Blueprint $table) {
            $table->dropColumn([
                'rumah_rt',
                'rumah_rw',
                'kantor_rt',
                'kantor_rw',
            ]);

            $table->string('jenis_kelamin')->nullable();
            $table->string('agama')->nullable();
            $table->string('status_perkawinan')->nullable();
        });
    }
};
