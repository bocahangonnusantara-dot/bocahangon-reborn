<?php
namespace App\Services;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
class PembukuanSptTahunanService {
 public function sumber(int $tahun): array {
  $rows=DB::table('pembukuan_jurnal as j')->join('pembukuan_transaksi as t','t.id','=','j.transaksi_id')->join('pembukuan_akun as a','a.id','=','j.akun_id')->whereBetween('t.tanggal_transaksi',[$tahun.'-01-01',$tahun.'-12-31'])->whereIn('a.kode_akun',['4100','4200'])->selectRaw('MONTH(t.tanggal_transaksi) as bulan,a.kode_akun,SUM(j.kredit-j.debit) as nilai')->groupByRaw('MONTH(t.tanggal_transaksi),a.kode_akun')->get();
  $bulan=array_fill(1,12,['notaris'=>'0.00','ppat'=>'0.00']);
  foreach($rows as $r) $bulan[$r->bulan][$r->kode_akun==='4100'?'notaris':'ppat']=(string)$r->nilai;
  $n=$p='0.00'; foreach($bulan as $r){$n=bcadd($n,$r['notaris'],2);$p=bcadd($p,$r['ppat'],2);}
  $biaya=app(PembukuanLaporanJurnalService::class)->rugiLaba($tahun.'-01-01',$tahun.'-12-31')['total']['beban'];
  return ['bulan'=>$bulan,'notaris'=>$n,'ppat'=>$p,'biaya'=>$biaya];
 }
 public function hitung(array $s,array $d): array {
  $bruto=bcadd($s['notaris'],$s['ppat'],2);
  if(bccomp($s['notaris'],'0',2)<0 || bccomp($s['ppat'],'0',2)<0) throw ValidationException::withMessages(['metode'=>'Pendapatan tahunan negatif; rekonsiliasi jurnal dahulu.']);
  $ptkp=(string)(54000000+4500000*((int)$d['tanggungan']+($d['status_kawin']==='K'?1:0)));
  $netoN=$netoP=null;
  if($d['metode']==='nppn'){
   if(bccomp(bcadd($bruto,(string)$d['omzet_lain'],2),'4800000000',2)>=0) throw ValidationException::withMessages(['metode'=>'Batas omzet NPPN tercapai. Gunakan Pembukuan.']);
   $netoN=bcdiv(bcmul($s['notaris'],(string)$d['norma_notaris'],4),'100',2);
   $netoP=bcdiv(bcmul($s['ppat'],(string)$d['norma_ppat'],4),'100',2);
   $neto=bcadd($netoN,$netoP,2);
  }else{$neto=bcadd(bcsub($bruto,(string)$d['biaya_fiskal'],2),(string)$d['koreksi_neto'],2);}
  $neto=bcadd($neto,(string)$d['neto_lain'],2);
  $dasar=bcsub($neto,$ptkp,2); $pkp=bccomp($dasar,'0',2)>0?bcmul(bcdiv($dasar,'1000',0),'1000',0):'0';
  $lapisan=[];$sisa=$pkp;$pph='0';
  foreach([[60000000,5],[190000000,15],[250000000,25],[4500000000,30],[null,35]] as [$batas,$tarif]){
   $nilai=$batas!==null&&bccomp($sisa,(string)$batas,0)>0?(string)$batas:$sisa;
   $pajak=bcdiv(bcmul($nilai,(string)$tarif,0),'100',0);$pph=bcadd($pph,$pajak,0);$sisa=bcsub($sisa,$nilai,0);
   $lapisan[]=['dasar'=>$nilai,'tarif'=>$tarif,'pajak'=>$pajak,'akumulasi'=>$pph];
  }
  return compact('bruto','neto','netoN','netoP','ptkp','pkp','lapisan','pph');
 }
}
