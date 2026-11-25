
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('layanan', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kategori_layanan_id')
                ->constrained('kategori_layanan')
                ->restrictOnDelete();

            $table->string('kode')->unique();

            $table->string('nama');

            $table->string('slug');

            $table->text('deskripsi')->nullable();

            $table->unsignedInteger('urutan')->default(0);

            $table->boolean('aktif')->default(true);

            $table->timestamps();

            $table->unique([
                'kategori_layanan_id',
                'slug'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('layanan');
    }
};
