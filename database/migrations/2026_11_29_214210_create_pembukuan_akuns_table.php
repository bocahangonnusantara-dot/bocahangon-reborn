
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembukuan_akun', function (Blueprint $table) {

            $table->id();

            // RELASI AKUN INDUK

            $table->foreignId('parent_id')
                ->nullable()
                ->constrained('pembukuan_akun')
                ->restrictOnDelete();

            // IDENTITAS AKUN

            $table->string('kode_akun', 30)
                ->unique();

            $table->string('nama_akun', 255);

            // KELOMPOK AKUNTANSI

            $table->enum('kelompok_akun', [
                'aset',
                'kewajiban',
                'ekuitas',
                'pendapatan',
                'beban',
            ])->index();

            // KATEGORI SUBMENU AKUN

            $table->enum('jenis_akun', [
                'aset',
                'modal',
                'pemasukan',
                'pengeluaran',
                'hutang',
                'piutang',
            ])->index();

            // SALDO NORMAL

            $table->enum('saldo_normal', [
                'debit',
                'kredit',
            ]);

            // PENGATURAN AKUN

            $table->boolean('is_posting')
                ->default(true);

            $table->text('keterangan')
                ->nullable();

            $table->boolean('is_active')
                ->default(true);

            // PENGGUNA PEMBUAT AKUN

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            // WAKTU PENCATATAN

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembukuan_akun');
    }
};
