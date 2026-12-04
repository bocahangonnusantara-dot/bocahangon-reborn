<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void {Schema::table('pembukuan_slip_gaji',function(Blueprint $t){$t->foreignId('transaksi_pembayaran_id')->nullable()->unique()->constrained('pembukuan_transaksi')->restrictOnDelete();$t->json('snapshot_pembayaran')->nullable();});}
 public function down():void {if(\Illuminate\Support\Facades\DB::table('pembukuan_slip_gaji')->whereNotNull('transaksi_pembayaran_id')->exists())throw new \RuntimeException('Pembayaran sudah tercatat. Rollback ditolak.');Schema::table('pembukuan_slip_gaji',function(Blueprint $t){$t->dropForeign(['transaksi_pembayaran_id']);$t->dropUnique(['transaksi_pembayaran_id']);$t->dropColumn(['transaksi_pembayaran_id','snapshot_pembayaran']);});}
};
