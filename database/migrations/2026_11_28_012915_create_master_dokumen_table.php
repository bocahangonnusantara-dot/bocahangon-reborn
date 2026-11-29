<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('master_dokumen', function (Blueprint $table) {

            $table->id();

            // IDENTITAS DOKUMEN
            $table->string('nama_dokumen', 255)->unique();
            $table->string('singkatan', 100)->nullable();

            // SATUAN DEFAULT
            $table->enum('satuan_default', [
                'lembar',
                'berkas',
                'buah'
            ]);

            // PENGGUNA YANG MEMBUAT DATA
            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamps();

            // INDEX PENCARIAN
            $table->index('singkatan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('master_dokumen');
    }
};