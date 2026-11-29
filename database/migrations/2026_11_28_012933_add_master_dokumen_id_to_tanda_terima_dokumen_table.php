<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tanda_terima_dokumen', function (Blueprint $table) {

            $table->foreignId('master_dokumen_id')
                ->nullable()
                ->after('tanda_terima_id')
                ->constrained('master_dokumen')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('tanda_terima_dokumen', function (Blueprint $table) {

            $table->dropForeign(['master_dokumen_id']);
            $table->dropColumn('master_dokumen_id');
        });
    }
};