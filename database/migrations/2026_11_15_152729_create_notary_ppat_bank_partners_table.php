
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notary_ppat_bank_partners', function (Blueprint $table) {
            $table->id();

            $table->foreignId('notary_ppat_profile_id')
                ->constrained('notary_ppat_profiles')
                ->cascadeOnDelete();

            $table->string('jenis');
            $table->string('nama');
            $table->string('cabang')->nullable();
            $table->string('nomor_pks')->nullable();

            $table->string('status')->default('Aktif');

            $table->date('tanggal_mulai');
            $table->date('tanggal_akhir')->nullable();

            $table->unsignedBigInteger('province_id')->nullable();
            $table->unsignedBigInteger('regency_id')->nullable();

            $table->string('pic')->nullable();
            $table->string('telepon')->nullable();

            $table->text('keterangan')->nullable();
            $table->string('file_pks')->nullable();

            $table->timestamps();

            $table->index([
                'notary_ppat_profile_id',
                'status'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notary_ppat_bank_partners');
    }
};
