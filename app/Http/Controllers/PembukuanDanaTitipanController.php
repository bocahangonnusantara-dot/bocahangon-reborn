<?php
namespace App\Http\Controllers;
use App\Services\PembukuanDanaTitipanService;
class PembukuanDanaTitipanController extends Controller
{
    public function index(PembukuanDanaTitipanService $service)
    {
        return view('pembukuan.data.dana-titipan', ['data'=>$service->ringkasan(), 'mutasi'=>app(\App\Services\PembukuanDanaTitipanMutasiService::class)->saldo()]);
    }
    public function preview(\Illuminate\Http\Request $request, \App\Services\PembukuanDanaTitipanMutasiService $service)
    {
        $v = $service->periksa($request->only(['invoice_rincian_id','jenis','tanggal','jumlah','metode','penerima','keterangan','request_id']));
        return response()->json(['jumlah'=>$v['jumlah'],'sisa_sebelum'=>$v['sisa_sebelum'],'sisa_sesudah'=>$v['sisa_sesudah'],'siap_posting'=>false])->header('Cache-Control','no-store');
    }
    public function store(\Illuminate\Http\Request $request, \App\Services\PembukuanJurnalTitipanService $service)
    {
        $result=$service->simpan($request->only(['invoice_rincian_id','jenis','tanggal','jumlah','metode','penerima','keterangan','request_id']),$request->user());
        return response()->json(['mutasi_id'=>$result['mutasi_id']],201)->header('Cache-Control','no-store');
    }
}
