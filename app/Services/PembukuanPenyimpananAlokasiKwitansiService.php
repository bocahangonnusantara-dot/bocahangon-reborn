<?php
declare(strict_types=1);
namespace App\Services;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Kwitansi;
use InvalidArgumentException;

/** Staged service: no controller calls until cancellation and classification are integrated. */
class PembukuanPenyimpananAlokasiKwitansiService
{
    public function __construct(private PembukuanAlokasiKwitansiService $kalkulator) {}

    public function audit(int $invoiceId): array
    {
        $invoice = DB::table('invoice')->where('id',$invoiceId)->whereNull('deleted_at')->first();
        if (!$invoice) throw new InvalidArgumentException('Invoice tidak ditemukan.');
        $legacy = DB::table('kwitansi as k')->leftJoin('kwitansi_alokasi as a','a.kwitansi_id','=','k.id')
            ->where('k.invoice_id',$invoiceId)->where('k.status','aktif')->whereNull('k.deleted_at')->whereNull('a.id');
        return ['invoice_id'=>$invoiceId,'total_dibayar'=>(string)$invoice->total_dibayar,
            'sisa_tagihan'=>(string)$invoice->sisa_tagihan,'kwitansi_belum_alokasi'=>$legacy->count(),
            'nominal_belum_alokasi'=>(string)$legacy->sum('k.jumlah_pembayaran')];
    }

    /** Only call for a newly inserted receipt, inside its enclosing transaction, with invoice locked first.
     * Confirmation map must come from trusted server-side classification, not raw request input.
     */
    public function simpanBaru(Kwitansi $kwitansi, User $user, string $metode, array $titipan, array $khusus=[]): array
    {
        if (DB::transactionLevel() < 1 || !$kwitansi->wasRecentlyCreated || !$kwitansi->exists)
            throw new InvalidArgumentException('Wajib Kwitansi baru dalam transaksi penyimpanan.');
        return DB::transaction(function () use ($kwitansi,$user,$metode,$titipan,$khusus) {
            $invoice = DB::table('invoice')->where('id',$kwitansi->invoice_id)->whereNull('deleted_at')->lockForUpdate()->first();
            if (!$invoice) throw new InvalidArgumentException('Invoice tidak ditemukan.');
            $receipts = Kwitansi::aktif()->where('invoice_id',$invoice->id)->orderBy('id')->lockForUpdate()->get();
            $k = $receipts->firstWhere('id',$kwitansi->id);
            if (!$k || !$user->exists) throw new InvalidArgumentException('Kwitansi atau pengguna tidak valid.');
            if (DB::table('kwitansi_alokasi')->where('kwitansi_id',$k->id)->exists()) throw new InvalidArgumentException('Alokasi sudah tersedia.');
            $rows = DB::table('invoice_rincian as r')->join('invoice_kelompok as g','g.id','=','r.invoice_kelompok_id')
                ->where('g.invoice_id',$invoice->id)->select('r.*')->orderBy('r.id')->lockForUpdate()->get();
            $paid=[]; $total='0.00'; $previous='0.00';
            foreach ($rows as $r) { $paid[$r->id]='0.00'; $total=bcadd($total,(string)$r->jumlah,2); }
            if (bccomp($total,(string)$invoice->total_tagihan,2)!==0) throw new InvalidArgumentException('Rincian Invoice tidak seimbang.');
            foreach ($receipts as $old) {
                if ($old->id === $k->id) continue;
                $a=DB::table('kwitansi_alokasi')->where('kwitansi_id',$old->id)->first();
                if (!$a || (int)$a->invoice_id !== (int)$invoice->id || bccomp((string)$a->total_pembayaran,(string)$old->jumlah_pembayaran,2)!==0)
                    throw new InvalidArgumentException('Pembayaran historis perlu rekonsiliasi.');
                $sum='0.00';
                foreach (DB::table('kwitansi_alokasi_rincian')->where('alokasi_id',$a->id)->get() as $d) {
                    if (!isset($paid[$d->invoice_rincian_id]) || bccomp((string)$d->jumlah,'0',2)<0) throw new InvalidArgumentException('Riwayat alokasi tidak valid.');
                    $paid[$d->invoice_rincian_id]=bcadd($paid[$d->invoice_rincian_id],(string)$d->jumlah,2);
                    $sum=bcadd($sum,(string)$d->jumlah,2);
                }
                if (bccomp($sum,(string)$old->jumlah_pembayaran,2)!==0) throw new InvalidArgumentException('Riwayat alokasi tidak seimbang.');
                $previous=bcadd($previous,$sum,2);
            }
            $input=[]; $descriptions=[];
            foreach ($rows as $r) {
                $id=(int)$r->id;
                if (!is_bool($titipan[$id]??null)) throw new InvalidArgumentException('Klasifikasi titipan belum dikonfirmasi.');
                $sisa=bcsub((string)$r->jumlah,$paid[$id],2);
                if (bccomp($sisa,'0',2)<0) throw new InvalidArgumentException('Riwayat melebihi rincian.');
                $input[]=['invoice_rincian_id'=>$id,'sisa'=>$sisa,'titipan_terkonfirmasi'=>$titipan[$id]];
                $descriptions[$id]=$r->uraian_biaya;
            }
            if (count($titipan)!==count($input)) throw new InvalidArgumentException('Klasifikasi rincian tidak sesuai.');
            $before=bcsub($total,$previous,2);
            $after=bcsub($before,(string)$k->jumlah_pembayaran,2);
            if (bccomp($before,(string)$k->tagihan_sebelum_pembayaran,2)!==0 || bccomp($after,(string)$k->sisa_tagihan_saat_kwitansi,2)!==0)
                throw new InvalidArgumentException('Snapshot pembayaran tidak seimbang.');
            $hasil=$this->kalkulator->hitung($metode,(string)$k->jumlah_pembayaran,$input,$khusus);
            $now=now();
            $id=DB::table('kwitansi_alokasi')->insertGetId(['kwitansi_id'=>$k->id,'invoice_id'=>$invoice->id,'user_id'=>$user->id,
                'metode'=>$hasil['metode'],'total_pembayaran'=>$hasil['total_pembayaran'],'total_sisa_sesudah'=>$hasil['total_sisa_sesudah'],'created_at'=>$now,'updated_at'=>$now]);
            foreach ($hasil['alokasi'] as $d) DB::table('kwitansi_alokasi_rincian')->insert($d+['alokasi_id'=>$id,'uraian_biaya'=>$descriptions[$d['invoice_rincian_id']],
                'titipan_terkonfirmasi'=>$titipan[$d['invoice_rincian_id']],'created_at'=>$now,'updated_at'=>$now]);
            DB::table('kwitansi_riwayat')->insert(['kwitansi_id'=>$k->id,'jenis_aktivitas'=>'alokasi','data_sebelum'=>'{}',
                'data_sesudah'=>json_encode($hasil+['alokasi_id'=>$id],JSON_THROW_ON_ERROR),'alasan'=>'Alokasi pembayaran awal',
                'user_id'=>$user->id,'nama_pengguna'=>$user->name,'created_at'=>$now]);
            return $hasil+['alokasi_id'=>$id];
        });
    }
}
