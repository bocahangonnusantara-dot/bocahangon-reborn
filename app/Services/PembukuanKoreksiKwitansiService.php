<?php
namespace App\Services;
use App\Models\Kwitansi;
use App\Models\PembukuanTransaksi;
use App\Models\PembukuanAkun;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

class PembukuanKoreksiKwitansiService
{
    public function __construct(private PembukuanJurnalService $jurnal) {}
    public function simpan(int $id, string $jenis, string $tanggal, string $metode, string $alasan, User $user): array
    {
        if (DB::transactionLevel() < 1) throw new InvalidArgumentException('Koreksi wajib dalam transaksi Kwitansi.');
        return DB::transaction(function () use ($id,$jenis,$tanggal,$metode,$alasan,$user) {
            if (!in_array($jenis,['koreksi','batal'],true) || !in_array($metode,['tunai','transfer'],true) || trim($alasan)==='') throw new InvalidArgumentException('Parameter koreksi tidak valid.');
            $k=Kwitansi::aktif()->findOrFail($id);
            $invoiceId = $k->invoice_id;
            $invoice = DB::table('invoice')->where('id',$invoiceId)->whereNull('deleted_at')->lockForUpdate()->first();
            if (!$invoice) throw new InvalidArgumentException('Invoice tidak tersedia.');
            $k=Kwitansi::aktif()->where('invoice_id',$invoiceId)->lockForUpdate()->findOrFail($id);
            if (DB::table('pembukuan_titipan_mutasi')->where('invoice_id',$k->invoice_id)->lockForUpdate()->first(['id'])) throw new InvalidArgumentException('Invoice memiliki mutasi titipan; koreksi diblokir.');
            if ($jenis==='batal' && Kwitansi::aktif()->where('invoice_id',$k->invoice_id)->where('id','>',$id)->lockForUpdate()->first(['id'])) throw new InvalidArgumentException('Hanya Kwitansi terakhir dapat dibatalkan.');
            $asal=PembukuanTransaksi::where('sumber_kunci',"kwitansi:$id:terima")->lockForUpdate()->firstOrFail();
            $suffix = 'balik';
            $suffixGanti = 'ganti';
            {
                $latest = PembukuanTransaksi::where('sumber_modul','kwitansi')->where('sumber_id',$id)->where('sumber_kunci','like',"kwitansi:$id:ganti-%")->orderByDesc('id')->lockForUpdate()->first();
                if ($latest) $asal = $latest;
                $suffix = 'balik-'.$asal->id;
                $suffixGanti = 'ganti-'.$asal->id;
            }
            if ($asal->status!=='aktif' || $asal->sumber_modul!=='kwitansi' || (int)$asal->sumber_id!==$id || bccomp((string)$asal->total_nominal,(string)$k->jumlah_pembayaran,2)!==0) throw new InvalidArgumentException('Jurnal asal tidak valid.');
            if (PembukuanTransaksi::where('sumber_kunci',"kwitansi:$id:$suffix")->lockForUpdate()->first(['id'])) throw new InvalidArgumentException('Jurnal pembalik sudah tersedia.');
            $bank=PembukuanAkun::where('kode_akun',$k->metode_pembayaran==='tunai'?'1110':'1120')->firstOrFail();
            $baru=PembukuanAkun::where('kode_akun',$metode==='tunai'?'1110':'1120')->firstOrFail();
            $balik=[];$ganti=[];$d='0.00';$c='0.00';$n=0;
            foreach($asal->jurnal()->lockForUpdate()->get() as $r){
                $debit=(string)$r->debit;$kredit=(string)$r->kredit;
                if(bccomp($debit,'0',2)<0 || bccomp($kredit,'0',2)<0 || ((bccomp($debit,'0',2)>0)===(bccomp($kredit,'0',2)>0))) throw new InvalidArgumentException('Baris asal tidak valid.');
                $akun=(int)$r->akun_id;
                if(bccomp($debit,'0',2)>0){if($akun!==(int)$bank->id)throw new InvalidArgumentException('Akun penerimaan tidak sesuai.');$n++;}
                elseif($akun===(int)$bank->id || $akun===(int)$baru->id)throw new InvalidArgumentException('Akun kredit tidak sesuai.');
                $d=bcadd($d,$debit,2);$c=bcadd($c,$kredit,2);
                $balik[]=['akun_id'=>$akun,'debit'=>$kredit,'kredit'=>$debit];
                $ganti[]=['akun_id'=>bccomp($debit,'0',2)>0?(int)$baru->id:$akun,'debit'=>$debit,'kredit'=>$kredit];
            }
            if($n!==1 || bccomp($d,$c,2)!==0 || bccomp($d,(string)$k->jumlah_pembayaran,2)!==0)throw new InvalidArgumentException('Jurnal asal tidak seimbang.');
            $catat=function($rows,$tgl,$suffix)use($id,$k,$user,$alasan){return $this->jurnal->catat(['request_id'=>(string)Str::uuid(),'jenis_transaksi'=>'penyesuaian','tanggal_transaksi'=>$tgl,'nama_pihak'=>$k->diterima_dari,'uraian'=>'Koreksi '.$suffix.' '.$k->nomor_kwitansi,'nomor_referensi'=>$k->nomor_kwitansi,'keterangan'=>$alasan],$rows,$user,['sumber_modul'=>'kwitansi','sumber_id'=>$id,'sumber_kunci'=>"kwitansi:$id:$suffix"]);};
            $b=$catat($balik,$asal->tanggal_transaksi->format('Y-m-d'),$suffix);
            $g=$jenis==='koreksi'?$catat($ganti,$tanggal,$suffixGanti):null;
            return ['pembalik'=>$b,'pengganti'=>$g];
        });
    }
}
