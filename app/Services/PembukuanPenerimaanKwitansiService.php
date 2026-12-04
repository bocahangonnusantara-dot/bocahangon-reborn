<?php
namespace App\Services;
use App\Models\Kwitansi;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

class PembukuanPenerimaanKwitansiService
{
    public function __construct(private PembukuanPemetaanInvoiceService $peta, private PembukuanValidasiJurnalKwitansiService $validasi, private PembukuanJurnalService $jurnal) {}
    public function periksa(int $id, array $pengakuan): array
    {
        $k=Kwitansi::aktif()->findOrFail($id);
        $h=DB::table('kwitansi_alokasi')->where('kwitansi_id',$id)->first();
        if (!$h || (int)$h->invoice_id !== (int)$k->invoice_id || bccomp($h->total_pembayaran,$k->jumlah_pembayaran,2)!==0) throw new InvalidArgumentException('Alokasi belum tersedia atau tidak sesuai.');
        $p=$this->peta->petakan((int)$k->invoice_id);
        if (!$p['seimbang']) throw new InvalidArgumentException('Invoice tidak seimbang.');
        $map=collect($p['rincian'])->keyBy('invoice_rincian_id');
        $rows=DB::table('kwitansi_alokasi_rincian')->where('alokasi_id',$h->id)->get();
        if ($rows->count()!==$map->count()) throw new InvalidArgumentException('Rincian alokasi tidak lengkap.');
        $alokasi=[]; $used=[];
        foreach($rows as $r){
            $m=$map->get($r->invoice_rincian_id);
            if (!$m || bccomp($r->jumlah,'0',2)<0 || bccomp($r->sisa_sesudah,'0',2)<0 || bccomp($r->sisa_sebelum,$m['jumlah'],2)>0 || bccomp(bcsub($r->sisa_sebelum,$r->jumlah,2),$r->sisa_sesudah,2)!==0) throw new InvalidArgumentException('Snapshot alokasi tidak valid.');
            if (bccomp($r->jumlah,'0',2)===0) continue;
            if ($r->titipan_terkonfirmasi) { $kode='2600'; }
            else {
                $kode=$pengakuan[$r->invoice_rincian_id]??null;
                $allowed=$m['kode_akun_usulan'];
                if (!in_array($allowed,['4100','4200','4300'],true) || !in_array($kode,[$allowed,'2700'],true)) throw new InvalidArgumentException('Pengakuan pendapatan perlu konfirmasi sesuai rincian.');
                $used[]=(int)$r->invoice_rincian_id;
            }
            $alokasi[]=['kode_akun'=>$kode,'jumlah'=>(string)$r->jumlah];
        }
        if(array_diff(array_keys($pengakuan),$used)) throw new InvalidArgumentException('Konfirmasi memuat rincian yang tidak diperlukan.');
        return $this->validasi->periksa($id,$alokasi);
    }
    public function simpanBaru(Kwitansi $k, User $user): int
    {
        if (DB::transactionLevel() < 1 || !$k->wasRecentlyCreated || !$k->exists) {
            throw new InvalidArgumentException('Posting wajib bersama pembuatan Kwitansi baru.');
        }
        DB::table('invoice')->where('id',$k->invoice_id)->lockForUpdate()->first();
        Kwitansi::aktif()->lockForUpdate()->findOrFail($k->id);
        $h=DB::table('kwitansi_alokasi')->where('kwitansi_id',$k->id)->first();
        if (!$h) throw new InvalidArgumentException('Alokasi belum tersedia.');
        $pilihan=[];
        foreach(DB::table('kwitansi_alokasi_rincian')->where('alokasi_id',$h->id)->get() as $row) {
            // Penerimaan bukan titipan ditampung sampai pengakuan pendapatan.
            if (!$row->titipan_terkonfirmasi && bccomp($row->jumlah,'0',2)>0) $pilihan[$row->invoice_rincian_id]='2700';
        }
        $r=$this->periksa($k->id,$pilihan);
        $trx=$this->jurnal->catat(['request_id'=>(string)Str::uuid(),'jenis_transaksi'=>'pemasukan','tanggal_transaksi'=>substr((string)$k->tanggal_kwitansi,0,10),'nama_pihak'=>$k->diterima_dari,'uraian'=>'Penerimaan Kwitansi '.$k->nomor_kwitansi,'nomor_referensi'=>$k->nomor_kwitansi],$r['jurnal'],$user,$r['sumber']);
        return (int)$trx->id;
    }
    public function ujiRollback(array $konfirmasi, User $user): array
    {
        if(!app()->runningInConsole() || DB::transactionLevel()!==0 || !$konfirmasi) throw new \LogicException('Uji hanya melalui CLI tanpa transaksi luar.');
        DB::beginTransaction();
        try {
            $hasil=[];
            foreach($konfirmasi as $id=>$pilihan){
                $k=Kwitansi::aktif()->findOrFail($id);
                DB::table('invoice')->where('id',$k->invoice_id)->lockForUpdate()->first();
                $k=Kwitansi::aktif()->lockForUpdate()->findOrFail($id);
                $r=$this->periksa((int)$id,$pilihan);
                $trx=$this->jurnal->catat(['request_id'=>(string)Str::uuid(),'jenis_transaksi'=>'pemasukan','tanggal_transaksi'=>substr((string)$k->tanggal_kwitansi,0,10),'nama_pihak'=>$k->diterima_dari,'uraian'=>'Penerimaan Kwitansi '.$k->nomor_kwitansi,'nomor_referensi'=>$k->nomor_kwitansi],$r['jurnal'],$user,$r['sumber']);
                $hasil[]=['kwitansi_id'=>$id,'transaksi_id'=>$trx->id,'jurnal'=>$r['jurnal']];
            }
            return $hasil;
        } finally { DB::rollBack(); }
    }
}
