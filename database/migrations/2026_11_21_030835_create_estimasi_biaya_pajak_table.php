<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('estimasi_biaya_pajak', function (Blueprint $table) {
            $table->id();

            $table->foreignId('estimasi_biaya_id')
                ->constrained('estimasi_biaya')
                ->cascadeOnDelete();

            $table->string('objek_uuid', 100);

            // pph atau bphtb
            $table->string('jenis_pajak', 20);

            // ajb atau aphb, jika berlaku
            $table->string('jenis_layanan_pajak', 30)->nullable();

            $table->decimal('dasar_pengenaan', 18, 2)->default(0);
            $table->decimal('tarif', 10, 4)->default(0);
            $table->decimal('npoptkp', 18, 2)->default(0);
            $table->decimal('nilai_kena_pajak', 18, 2)->default(0);

            $table->string('pernah_memperoleh_hak', 20)->nullable();

            // PARAMETER APHB
            $table->unsignedInteger('jumlah_ahli_waris')->nullable();
            $table->unsignedInteger('jumlah_penerima_hak')->nullable();
            $table->unsignedInteger('sisa_ahli_waris')->nullable();

            $table->decimal('jumlah', 18, 2)->default(0);

            $table->timestamps();

            $table->unique(
                ['estimasi_biaya_id', 'objek_uuid', 'jenis_pajak', 'jenis_layanan_pajak'],
                'estimasi_pajak_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('estimasi_biaya_pajak');
    }
};