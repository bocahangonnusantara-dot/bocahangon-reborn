<?php
namespace App\Http\Controllers;
use App\Models\PembukuanSptTahunan;
use App\Models\PembukuanAset;
use App\Services\PembukuanLaporanJurnalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
class PembukuanSptHartaController extends Controller {
 private function owner(Request $r,PembukuanSptTahunan $spt): void { abort_unless((int)$spt->user_id===(int)$r->user()->id,404); }
 private function rows($spt) { return DB::table('pembukuan_spt_harta')->where('spt_id',$spt->id); }
 public static function total(PembukuanSptTahunan $spt): string { return (string)DB::table('pembukuan_spt_harta')->where('spt_id',$spt->id)->sum('nilai'); }
 private function cutoff($spt): string { return min(sprintf('%04d-12-31',$spt->tahun_pajak),now()->toDateString()); }
 public function index(Request $r,PembukuanSptTahunan $spt) { $this->owner($r,$spt); $rows=$this->rows($spt)->orderBy('sumber')->orderBy('id')->get(); $cutoff=$this->cutoff($spt); $edit=$r->filled('edit')?$this->rows($spt)->where('id',$r->integer('edit'))->firstOrFail():null; return view('pembukuan.spt-tahunan.harta',compact('spt','rows','cutoff','edit')); }
 public function sync(Request $r,PembukuanSptTahunan $spt,PembukuanLaporanJurnalService $service) {
 $this->owner($r,$spt);
 DB::transaction(function()use($spt,$service){
 $row=PembukuanSptTahunan::lockForUpdate()->findOrFail($spt->id); abort_unless($row->status==='draft',409); $date=$this->cutoff($row); abort_if($date< sprintf('%04d-01-01',$row->tahun_pajak),422);
 $assets=PembukuanAset::query()->whereDate('tanggal_perolehan','<=',$date)->whereDoesntHave('pelepasan',fn($q)=>$q->whereDate('tanggal_pelepasan','<=',$date))->get();
 $data=[]; foreach($assets as $a){ $data[]=['sumber'=>'aset','referensi'=>(string)$a->id,'nama'=>$a->nama_aset,'tahun'=>$a->tahun_perolehan,'nilai'=>$a->nilai_perolehan,'catatan'=>$a->kode_aset.' / '.$a->peruntukan]; }
 $saldo=$service->informasiSaldo($date)['total']; foreach(['kas'=>'Kas Kantor','bank'=>'Bank Kantor'] as $key=>$name){ if(bccomp((string)$saldo[$key],'0',2)>0)$data[]=['sumber'=>'saldo','referensi'=>$key,'nama'=>$name,'tahun'=>null,'nilai'=>$saldo[$key],'catatan'=>'Saldo jurnal pada tanggal acuan']; }
 $keep=[]; foreach($data as $d){ $key=['spt_id'=>$row->id,'sumber'=>$d['sumber'],'referensi'=>$d['referensi']]; $existing=DB::table('pembukuan_spt_harta')->where($key)->first(); $d['tanggal_acuan']=$date; $d['updated_at']=now(); if($existing){ DB::table('pembukuan_spt_harta')->where('id',$existing->id)->update($d); $keep[]=$existing->id; }else{$keep[]=DB::table('pembukuan_spt_harta')->insertGetId($key+$d+['created_at'=>now()]);} }
 $this->rows($row)->whereIn('sumber',['aset','saldo'])->whereNotIn('id',$keep)->delete();
 $row->sinkron_harta=$date; $row->save();
 },5); return redirect()->route('pembukuan.spt-tahunan.harta',$spt)->with('success','Daftar harta otomatis diperbarui. Periksa kelengkapan dan kemungkinan duplikasi.'); }
 public function save(Request $r,PembukuanSptTahunan $spt){ $this->owner($r,$spt); $d=$r->validate(['id'=>'nullable|integer|min:1','kode'=>'nullable|string|max:20','nama'=>'required|string|max:255','tahun'=>'nullable|integer|min:1900|max:'.$spt->tahun_pajak,'nilai'=>'required|integer|min:0|max:999999999999999','catatan'=>'nullable|string|max:2000']);
 DB::transaction(function()use($spt,$d){ $row=PembukuanSptTahunan::lockForUpdate()->findOrFail($spt->id); abort_unless($row->status==='draft',409); $id=$d['id']??null; unset($d['id']); if($id){$old=$this->rows($row)->where('id',$id)->firstOrFail(); if($old->sumber!=='manual')$d=['kode'=>$d['kode']??null]; else $d['tanggal_acuan']=$this->cutoff($row); $this->rows($row)->where('id',$id)->update($d+['updated_at'=>now()]);}else{$this->rows($row)->insert($d+['spt_id'=>$row->id,'sumber'=>'manual','referensi'=>(string)Str::uuid(),'tanggal_acuan'=>$this->cutoff($row),'created_at'=>now(),'updated_at'=>now()]);} },5); return redirect()->route('pembukuan.spt-tahunan.harta',$spt)->with('success','Data harta disimpan.'); }
 public function remove(Request $r,PembukuanSptTahunan $spt,int $harta){$this->owner($r,$spt); DB::transaction(function()use($spt,$harta){$row=PembukuanSptTahunan::lockForUpdate()->findOrFail($spt->id);abort_unless($row->status==='draft',409);$this->rows($row)->where('sumber','manual')->where('id',$harta)->firstOrFail();$this->rows($row)->where('id',$harta)->delete();},5);return redirect()->route('pembukuan.spt-tahunan.harta',$spt)->with('success','Harta manual dihapus.');}
}
