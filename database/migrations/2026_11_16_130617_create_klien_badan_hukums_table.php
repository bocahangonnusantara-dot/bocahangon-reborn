
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('klien_badan_hukums', function (Blueprint $table) {
            $table->id();

            // 01. IDENTITAS BADAN HUKUM
            $table->string('nama');
            $table->string('jenis');

            // 02. ADMINISTRASI BADAN HUKUM
            $table->string('npwp', 30)->nullable();
            $table->string('nib', 30)->nullable();

            // 03. ALAMAT BADAN HUKUM
            $table->string('province_id', 20)->nullable();
            $table->string('regency_id', 20)->nullable();
            $table->string('district_id', 20)->nullable();
            $table->string('village_id', 20)->nullable();

            $table->text('jalan')->nullable();
            $table->string('rt', 3)->nullable();
            $table->string('rw', 3)->nullable();
            $table->string('kode_pos', 10)->nullable();

            // 04. KONTAK BADAN HUKUM
            $table->string('no_telp', 30)->nullable();
            $table->string('email')->nullable();

            $table->timestamps();

            // INDEX PENCARIAN
            $table->index('nama');
            $table->index('jenis');
            $table->index('regency_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('klien_badan_hukums');
    }
};
