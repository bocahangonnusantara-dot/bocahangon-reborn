
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembukuan_aset', function (Blueprint $table) {

            $table->id();

            // RELASI MASTER AKUN

            $table->foreignId('akun_id')
                ->constrained('pembukuan_akun')
                ->restrictOnDelete();

            // IDENTITAS ASET

            $table->string('kode_aset', 50)->unique();

            $table->string('nama_aset', 255);

            $table->enum('kelompok_aset', [
                'kas',
                'bank',
                'setara_kas',
                'investasi',
                'tanah_bangunan',
                'kendaraan',
                'peralatan',
                'lainnya',
            ])->index();

            $table->enum('peruntukan', [
                'usaha',
                'pribadi',
            ])->index();

            // DATA PEROLEHAN

            $table->date('tanggal_perolehan')
                ->nullable();

            $table->unsignedSmallInteger('tahun_perolehan')
                ->nullable();

            $table->decimal('nilai_perolehan', 20, 2)
                ->nullable();

            // IDENTITAS DAN LOKASI

            $table->string('nomor_identitas', 255)
                ->nullable();

            $table->text('lokasi')
                ->nullable();

            $table->text('keterangan')
                ->nullable();

            // STATUS KEPEMILIKAN

            $table->enum('status', [
                'aktif',
                'dilepas',
            ])->default('aktif')->index();

            // PENGGUNA

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamps();

            $table->softDeletes();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembukuan_aset');
    }
};
