<?php
namespace App\Services;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
class PembukuanDanaTitipanMutasiService
{
    public function saldo(): array
    {
        $data=app(PembukuanDanaTitipanService::class)->ringkasan();
        $rows=[];
        foreach($data['rincian'] as $r){
            $id=$r->invoice_rincian_id;
            if(!isset($rows[$id])) $rows[$id]=['id'=>$id,'invoice_id'=>$r->invoice_id,'invoice'=>$r->nomor_invoice,'klien'=>$r->nama_klien,'rincian'=>$r->uraian_biaya,'diterima'=>'0.00','penggunaan'=>'0.00','pengembalian'=>'0.00'];
            $rows[$id]['diterima']=bcadd($rows[$id]['diterima'],(string)$r->jumlah,2);
        }
        $riwayat=DB::table('pembukuan_titipan_mutasi')->orderByDesc('id')->get();
        foreach($riwayat as $m){
            if(!isset($rows[$m->invoice_rincian_id]) || $rows[$m->invoice_rincian_id]['invoice_id']!=$m->invoice_id) throw new \RuntimeException('Mutasi tanpa penerimaan yang sesuai; perlu rekonsiliasi.');
            $r=&$rows[$m->invoice_rincian_id]; $r[$m->jenis]=bcadd($r[$m->jenis],(string)$m->jumlah,2); unset($r);
        }
        $total=['diterima'=>'0.00','penggunaan'=>'0.00','pengembalian'=>'0.00','sisa'=>'0.00'];
        foreach($rows as &$r){$r['sisa']=bcsub(bcsub($r['diterima'],$r['penggunaan'],2),$r['pengembalian'],2); foreach($total as $k=>$v) $total[$k]=bcadd($v,$r[$k],2); } unset($r);
        return ['rows'=>$rows,'total'=>$total,'riwayat'=>$riwayat];
    }
    public function periksa(array $input): array
    {
        $v=Validator::make($input,['invoice_rincian_id'=>'required|integer|min:1','jenis'=>'required|in:penggunaan,pengembalian','tanggal'=>'required|date_format:Y-m-d|before_or_equal:today','jumlah'=>['required','regex:/^[0-9]{1,16}(\.[0-9]{1,2})?$/D'],'metode'=>'required|in:tunai,transfer','penerima'=>'nullable|string|max:200','bukti'=>'nullable|string|max:150','keterangan'=>'nullable|string|max:1000','request_id'=>'required|uuid'])->validate();
        foreach (['penerima','bukti','keterangan'] as $field) { $v[$field] = $v[$field] ?? ''; }
        $r=$this->saldo()['rows'][$v['invoice_rincian_id']]??null;
        if(!$r || bccomp($v['jumlah'],'0',2)<=0 || bccomp($v['jumlah'],$r['sisa'],2)>0) throw ValidationException::withMessages(['jumlah'=>'Rincian tidak valid atau nominal melebihi sisa titipan.']);
        $v['invoice_id']=$r['invoice_id']; $v['jumlah']=bcadd($v['jumlah'],'0',2);
        return $v+['sisa_sebelum'=>$r['sisa'],'sisa_sesudah'=>bcsub($r['sisa'],$v['jumlah'],2),'siap_posting'=>false];
    }
    // Production writes intentionally disabled until atomic journal integration.
    public function simpan(array $input, \App\Models\User $user): array
    { return app(PembukuanJurnalTitipanService::class)->simpan($input,$user); }
    // CLI-only rollback exercise; never commits a mutation.
    public function ujiRollback(array $input, int $userId): array
    {
        if(!app()->runningInConsole() || DB::transactionLevel()!==0) throw new \LogicException('Uji hanya melalui CLI tanpa transaksi luar.');
        DB::beginTransaction();
        try {
            $v=$this->periksa($input);
            DB::table('invoice')->where('id',$v['invoice_id'])->lockForUpdate()->first();
            $v=$this->periksa($input);
            $row=array_intersect_key($v,array_flip(['invoice_id','invoice_rincian_id','jenis','tanggal','jumlah','metode','penerima','bukti','keterangan','request_id']));
            DB::table('pembukuan_titipan_mutasi')->insert($row+['user_id'=>$userId,'created_at'=>now(),'updated_at'=>now()]);
            return $this->saldo();
        } finally { DB::rollBack(); }
    }
}
