<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
    private const TABLES = ['pekerjaan_progres','pekerjaan_progres_tahapan','pekerjaan_progres_riwayat'];
    public function up(): void {
        if (DB::connection()->getDatabaseName() !== 'enotarius') throw new RuntimeException('Unexpected database');
        foreach (self::TABLES as $name) if (Schema::hasTable($name)) throw new RuntimeException('Table already exists: '.$name);
        $created = [];
        try {
            Schema::create('pekerjaan_progres', function (Blueprint $t) {
                $t->engine = 'InnoDB';
                $t->id(); $t->uuid('uuid')->unique();
                $t->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
                $t->foreignId('order_pekerjaan_id')->constrained('order_pekerjaan')->restrictOnDelete();
                $t->foreignId('order_pekerjaan_layanan_id')->unique()->constrained('order_pekerjaan_layanan')->restrictOnDelete();
                $t->foreignId('layanan_id')->constrained('layanan')->restrictOnDelete();
                $t->string('status',30)->default('belum_dimulai'); $t->unsignedTinyInteger('persentase')->default(0);
                $t->unsignedBigInteger('penanggung_jawab_id')->nullable();
                $t->dateTime('tanggal_mulai')->nullable(); $t->date('target_selesai')->nullable(); $t->dateTime('tanggal_selesai')->nullable();
                $t->text('catatan')->nullable(); $t->unsignedInteger('version')->default(1); $t->timestamps();
                $t->unique(['tenant_id','id'],'pp_tenant_id_unique');
                $t->index(['tenant_id','status'],'pp_tenant_status_idx');
                $t->foreign(['tenant_id','penanggung_jawab_id'],'pp_assignee_fk')->references(['tenant_id','id'])->on('tenant_users')->restrictOnDelete();
            });
            $created[] = self::TABLES[0];
            Schema::create('pekerjaan_progres_tahapan', function (Blueprint $t) {
                $t->engine = 'InnoDB'; $t->id(); $t->unsignedBigInteger('tenant_id'); $t->unsignedBigInteger('pekerjaan_progres_id');
                $t->string('kode',64); $t->string('nama'); $t->string('modul',30); $t->unsignedTinyInteger('bobot'); $t->unsignedInteger('urutan');
                $t->dateTime('selesai_at')->nullable(); $t->unsignedBigInteger('selesai_oleh')->nullable(); $t->text('catatan')->nullable(); $t->timestamps();
                $t->unique(['pekerjaan_progres_id','kode'],'ppt_code_unique');
                $t->foreign(['tenant_id','pekerjaan_progres_id'],'ppt_parent_fk')->references(['tenant_id','id'])->on('pekerjaan_progres')->restrictOnDelete();
                $t->foreign(['tenant_id','selesai_oleh'],'ppt_actor_fk')->references(['tenant_id','id'])->on('tenant_users')->restrictOnDelete();
            });
            $created[] = self::TABLES[1];
            Schema::create('pekerjaan_progres_riwayat', function (Blueprint $t) {
                $t->engine = 'InnoDB'; $t->id(); $t->unsignedBigInteger('tenant_id'); $t->unsignedBigInteger('pekerjaan_progres_id');
                $t->string('jenis_aktivitas',64); $t->json('data_sebelum')->nullable(); $t->json('data_sesudah'); $t->text('alasan')->nullable();
                $t->unsignedBigInteger('tenant_user_id'); $t->unsignedInteger('version'); $t->timestamp('created_at');
                $t->unique(['pekerjaan_progres_id','version'],'ppr_version_unique');
                $t->foreign(['tenant_id','pekerjaan_progres_id'],'ppr_parent_fk')->references(['tenant_id','id'])->on('pekerjaan_progres')->restrictOnDelete();
                $t->foreign(['tenant_id','tenant_user_id'],'ppr_actor_fk')->references(['tenant_id','id'])->on('tenant_users')->restrictOnDelete();
            });
            $created[] = self::TABLES[2];
        } catch (Throwable $e) {
            // Schema builder may create a table before a subsequent FK statement fails.
            foreach (array_reverse(self::TABLES) as $name) {
                if (Schema::hasTable($name) && DB::table($name)->exists()) throw new RuntimeException('Nonempty table; manual recovery required',0,$e);
            }
            foreach (array_reverse(self::TABLES) as $name) Schema::dropIfExists($name);
            throw $e;
        }
    }
    public function down(): void {
        foreach (self::TABLES as $name) if (Schema::hasTable($name) && DB::table($name)->exists()) throw new RuntimeException('Rollback blocked: progress data exists');
        foreach (array_reverse(self::TABLES) as $name) Schema::dropIfExists($name);
    }
};