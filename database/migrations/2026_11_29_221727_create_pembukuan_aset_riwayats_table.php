
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembukuan_aset_riwayat', function (Blueprint $table) {

            $table->id();

            // RELASI ASET

            $table->foreignId('aset_id')
                ->constrained('pembukuan_aset')
                ->restrictOnDelete();

            // AKTIVITAS

            $table->string('jenis_aktivitas', 30)
                ->index();

            $table->json('data_sebelum')
                ->nullable();

            $table->json('data_sesudah')
                ->nullable();

            $table->text('alasan')
                ->nullable();

            // IDENTITAS PENGGUNA

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('nama_pengguna', 255);

            // WAKTU AKTIVITAS

            $table->timestamp('created_at')
                ->useCurrent();

            $table->index([
                'aset_id',
                'created_at',
            ]);

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembukuan_aset_riwayat');
    }
};
