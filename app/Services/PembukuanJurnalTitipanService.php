<?php
namespace App\Services;
use App\Models\User;
use App\Models\PembukuanAkun;
use App\Models\PembukuanTransaksi;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
class PembukuanJurnalTitipanService {
 public function simpan(array $input, User $user): array { return $this->catatMutasi($input, $user); }
 public function ujiSimpan(array $input, User $user): array {
  if (!app()->runningInConsole() || config('enotarius.uji_posting_titipan') !== true || DB::transactionLevel() < 1) throw new \LogicException('Posting permanen belum aktif.');
  return $this->simulasi($input, $user);
 }
 private function tolak(string $pesan): never { throw ValidationException::withMessages(['jumlah'=>$pesan]); }
 public function simulasi(array $input, User $user): array {
  if(!app()->runningInConsole() || DB::transactionLevel()<1) throw new \LogicException('Wajib CLI dalam transaksi rollback.');
  return $this->catatMutasi($input,$user);
 }
 private function catatMutasi(array $input, User $user): array {
  $rid=filter_var($input['invoice_rincian_id']??null,FILTER_VALIDATE_INT);
  if(!$rid) $this->tolak('Rincian tidak valid.');
  $invoiceId=DB::table('invoice_kelompok as g')->join('invoice_rincian as r','r.invoice_kelompok_id','=','g.id')->where('r.id',$rid)->value('g.invoice_id');
  if(!$invoiceId) $this->tolak('Invoice tidak tersedia.');
  return DB::transaction(function() use($input,$user,$rid,$invoiceId){
   $invoice=DB::table('invoice')->where('id',$invoiceId)->whereNull('deleted_at')->lockForUpdate()->first();
   if(!$invoice) $this->tolak('Invoice tidak tersedia.');
   $relation=DB::table('invoice_kelompok as g')->join('invoice_rincian as r','r.invoice_kelompok_id','=','g.id')->where('r.id',$rid)->where('g.invoice_id',$invoiceId)->select('g.invoice_id')->lockForUpdate()->first();
   if(!$relation) $this->tolak('Relasi rincian Invoice berubah.');
   PembukuanAkun::whereIn('kode_akun',['2600','1110','1120'])->orderBy('id')->lockForUpdate()->get();
   $v=app(PembukuanDanaTitipanMutasiService::class)->periksa($input);
   if(DB::table('pembukuan_titipan_mutasi')->where('request_id',$v['request_id'])->exists()) $this->tolak('Permintaan sudah tercatat.');
   $akun=PembukuanAkun::whereIn('kode_akun',['2600','1110','1120'])->orderBy('id')->lockForUpdate()->get()->keyBy('kode_akun');
   $titip=$akun->get('2600'); $kas=$akun->get($v['metode']==='tunai'?'1110':'1120');
   if(!$titip || !$kas) $this->tolak('Akun belum tersedia.');
   $rows=DB::table('kwitansi as k')->join('kwitansi_alokasi as a','a.kwitansi_id','=','k.id')->join('kwitansi_alokasi_rincian as r','r.alokasi_id','=','a.id')->where('k.invoice_id',$v['invoice_id'])->where('k.status','aktif')->whereNull('k.deleted_at')->where('r.invoice_rincian_id',$v['invoice_rincian_id'])->where('r.titipan_terkonfirmasi',true)->where('r.jumlah','>',0)->select('k.id','k.tanggal_kwitansi')->get();
   if($rows->isEmpty()) $this->tolak('Penerimaan tidak tersedia.');
   foreach($rows as $r){
    $trx=PembukuanTransaksi::where('sumber_kunci',"kwitansi:{$r->id}:terima")->where('status','aktif')->first();
    $expected=DB::table('kwitansi_alokasi as a')->join('kwitansi_alokasi_rincian as r','r.alokasi_id','=','a.id')->where('a.kwitansi_id',$r->id)->where('r.titipan_terkonfirmasi',true)->sum('r.jumlah');
    $chain=PembukuanTransaksi::where('sumber_modul','kwitansi')->where('sumber_id',$r->id)->where('status','aktif')->get();
    $net='0.00';
    foreach($chain as $entry){
     if($entry->tanggal_transaksi->format('Y-m-d')>$v['tanggal']) $this->tolak('Tanggal mutasi mendahului jurnal penerimaan atau koreksi.');
     $net=bcadd($net,bcsub((string)$entry->jurnal()->where('akun_id',$titip->id)->sum('kredit'),(string)$entry->jurnal()->where('akun_id',$titip->id)->sum('debit'),2),2);
    }
    if(!$trx || $trx->sumber_modul!=='kwitansi' || (int)$trx->sumber_id!==(int)$r->id || substr((string)$r->tanggal_kwitansi,0,10)>$v['tanggal'] || bccomp($net,(string)$expected,2)!==0) $this->tolak('Penerimaan belum dijurnal atau saldo jurnal tidak sesuai.');
   }
   $saldo=function($id,$debit)use($v){$q=DB::table('pembukuan_jurnal as j')->join('pembukuan_transaksi as t','t.id','=','j.transaksi_id')->where('j.akun_id',$id)->where('t.tanggal_transaksi','<=',$v['tanggal']);return bcsub((string)(clone $q)->sum($debit?'j.debit':'j.kredit'),(string)(clone $q)->sum($debit?'j.kredit':'j.debit'),2);};
   if(bccomp($saldo($kas->id,true),$v['jumlah'],2)<0 || bccomp($saldo($titip->id,false),$v['jumlah'],2)<0) $this->tolak('Saldo akun tidak mencukupi.');
   $id=DB::table('pembukuan_titipan_mutasi')->insertGetId(array_intersect_key($v,array_flip(['invoice_id','invoice_rincian_id','jenis','tanggal','jumlah','metode','penerima','bukti','keterangan','request_id']))+['user_id'=>$user->id,'created_at'=>now(),'updated_at'=>now()]);
   $trx=app(PembukuanJurnalService::class)->catat(['request_id'=>$v['request_id'],'jenis_transaksi'=>'pengeluaran','tanggal_transaksi'=>$v['tanggal'],'nama_pihak'=>$v['penerima'],'uraian'=>'Mutasi titipan '.$v['jenis'],'nomor_referensi'=>$v['bukti'],'keterangan'=>$v['keterangan']],[['akun_id'=>$titip->id,'debit'=>$v['jumlah'],'kredit'=>'0.00'],['akun_id'=>$kas->id,'debit'=>'0.00','kredit'=>$v['jumlah']]],$user,['sumber_modul'=>'titipan_mutasi','sumber_id'=>$id,'sumber_kunci'=>"titipan-mutasi:$id"]);
   return ['mutasi_id'=>$id,'transaksi'=>$trx];
  });
 }
}
