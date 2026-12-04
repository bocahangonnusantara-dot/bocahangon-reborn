<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('pembukuan_hutang', function (Blueprint $table) {

            $table->enum('sumber_pencatatan', [
                'manual',
                'otomatis',
            ])
                ->default('manual')
                ->after('nomor_hutang')
                ->index();

            $table->string('sumber_modul', 100)
                ->nullable()
                ->after('sumber_pencatatan');

            $table->unsignedBigInteger('sumber_id')
                ->nullable()
                ->after('sumber_modul');

            $table->string('sumber_kunci', 191)
                ->nullable()
                ->unique()
                ->after('sumber_id');

            $table->index(
                ['sumber_modul', 'sumber_id'],
                'idx_hutang_sumber'
            );

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pembukuan_hutang', function (Blueprint $table) {

            $table->dropIndex('idx_hutang_sumber');

            $table->dropUnique(['sumber_kunci']);

            $table->dropIndex(['sumber_pencatatan']);

            $table->dropColumn([
                'sumber_pencatatan',
                'sumber_modul',
                'sumber_id',
                'sumber_kunci',
            ]);

        });
    }
};