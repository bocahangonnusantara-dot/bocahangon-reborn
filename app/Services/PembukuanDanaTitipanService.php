<?php
namespace App\Services;
use Illuminate\Support\Facades\DB;
class PembukuanDanaTitipanService
{
    public function ringkasan(): array
    {
        $dasar = DB::table('kwitansi as k')->where('k.status','aktif')->whereNull('k.deleted_at');
        $historis = (clone $dasar)->leftJoin('kwitansi_alokasi as a','a.kwitansi_id','=','k.id')->whereNull('a.id')->selectRaw('COUNT(*) as jumlah, COALESCE(SUM(k.jumlah_pembayaran),0) as nominal')->first();
        $rincian = (clone $dasar)->join('kwitansi_alokasi as a',function($j){$j->on('a.kwitansi_id','=','k.id')->on('a.invoice_id','=','k.invoice_id');})
            ->join('kwitansi_alokasi_rincian as r','r.alokasi_id','=','a.id')
            ->join('invoice as i','i.id','=','k.invoice_id')->join('order_pekerjaan as o','o.id','=','i.order_pekerjaan_id')
            ->where('r.titipan_terkonfirmasi',true)->where('r.jumlah','>',0)
            ->select('i.id as invoice_id','i.nomor_invoice','i.nama_klien','o.nomor_order','r.invoice_rincian_id','r.uraian_biaya','k.nomor_kwitansi','k.tanggal_kwitansi','r.jumlah')->orderBy('i.id')->orderBy('k.id')->orderBy('r.id')->get();
        $total='0.00'; $kelompok=[];
        foreach($rincian as $r){
            $total=bcadd($total,(string)$r->jumlah,2);
            $key=$r->invoice_id.':'.$r->invoice_rincian_id;
            if(!isset($kelompok[$key])) $kelompok[$key]=['invoice'=>$r->nomor_invoice,'order'=>$r->nomor_order,'klien'=>$r->nama_klien,'rincian'=>$r->uraian_biaya,'diterima'=>'0.00'];
            $kelompok[$key]['diterima']=bcadd($kelompok[$key]['diterima'],(string)$r->jumlah,2);
        }
        return ['total_diterima'=>$total,'kelompok'=>array_values($kelompok),'rincian'=>$rincian,'historis'=>$historis];
    }
}
