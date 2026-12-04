<?php
namespace App\Http\Controllers;
use App\Models\PembukuanSptTahunan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Database\UniqueConstraintViolationException;
class PembukuanSptTahunanController extends Controller {
 public function index(Request $request) {
  $filter=$request->validate(['tahun'=>'nullable|integer|min:2022|max:'.now()->year,'status'=>['nullable',Rule::in(['draft','siap_lapor','dilaporkan'])]]);
  $base=PembukuanSptTahunan::where('user_id',$request->user()->id);
  $counts=['total'=>(clone $base)->count()];
  foreach (['draft','siap_lapor','dilaporkan'] as $status) $counts[$status]=(clone $base)->where('status',$status)->count();
  $rows=(clone $base)->when($filter['tahun']??null,fn($q,$v)=>$q->where('tahun_pajak',$v))->when($filter['status']??null,fn($q,$v)=>$q->where('status',$v))->orderByDesc('tahun_pajak')->orderByDesc('pembetulan')->paginate(10)->withQueryString();
  return view('pembukuan.spt-tahunan.index',compact('counts','rows','filter'));
 }
 public function store(Request $request) {
  $data=$request->validate(['tahun_pajak'=>'required|integer|min:2022|max:'.now()->year,'metode'=>['required',Rule::in(['nppn','pembukuan'])]]);
  try { $spt=PembukuanSptTahunan::create($data+['user_id'=>$request->user()->id]); }
  catch (UniqueConstraintViolationException $e) { return back()->withErrors(['tahun_pajak'=>'SPT Normal tahun tersebut sudah tersedia.'])->withInput(); }
  return redirect()->route('pembukuan.spt-tahunan.show',$spt)->with('success','Draft SPT berhasil dibuat.');
 }
 public function show(Request $request,PembukuanSptTahunan $spt) {
  abort_unless((int)$spt->user_id === (int)$request->user()->id,404);
  return view('pembukuan.spt-tahunan.show',compact('spt'));
 }

 public function edit(Request $request,PembukuanSptTahunan $spt,\App\Services\PembukuanSptTahunanService $service) {
  abort_unless((int)$spt->user_id===(int)$request->user()->id,404); abort_unless($spt->status==='draft',409);
  $sumber=$service->sumber($spt->tahun_pajak);
  $profil=\App\Models\NotaryPpatProfile::where('user_id',$request->user()->id)->first();
  return view('pembukuan.spt-tahunan.edit',compact('spt','sumber','profil'));
 }
 public function update(Request $request,PembukuanSptTahunan $spt,\App\Services\PembukuanSptTahunanService $service) {
  abort_unless((int)$spt->user_id===(int)$request->user()->id,404);
  $d=$request->validate(['metode'=>'required|in:nppn,pembukuan','status_kawin'=>'required|in:TK,K','tanggungan'=>'required|integer|min:0|max:3','norma_notaris'=>'required_if:metode,nppn|nullable|numeric|min:0|max:100|decimal:0,2','norma_ppat'=>'required_if:metode,nppn|nullable|numeric|min:0|max:100|decimal:0,2','omzet_lain'=>'required|integer|min:0|max:999999999999999','neto_lain'=>'required|integer|min:0|max:999999999999999','biaya_fiskal'=>'required_if:metode,pembukuan|nullable|integer|min:0|max:999999999999999','koreksi_neto'=>'required_if:metode,pembukuan|nullable|integer|min:-999999999999999|max:999999999999999','versi'=>'required|string']);
  \Illuminate\Support\Facades\DB::transaction(function()use($spt,$d,$service){
   $row=PembukuanSptTahunan::lockForUpdate()->findOrFail($spt->id);abort_unless($row->status==='draft',409);
   abort_unless(hash('sha256',json_encode($row->getAttributes()))===$d['versi'],409,'Draft berubah. Buka ulang formulir.');
   $sumber=$service->sumber($row->tahun_pajak);$hasil=$service->hitung($sumber,$d);unset($d['versi']);
   $row->metode=$d['metode'];$row->bruto=$hasil['bruto'];$row->pph_terutang=$hasil['pph'];\App\Http\Controllers\PembukuanSptBuktiPotongController::refreshCredit($row);$row->snapshot=['input'=>$d,'sumber'=>$sumber,'hasil'=>$hasil];$row->save();
  });
  return redirect()->route('pembukuan.spt-tahunan.show',$spt)->with('success','Perhitungan draft berhasil disimpan.');
 }
}
