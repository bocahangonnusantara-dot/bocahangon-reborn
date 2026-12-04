<?php
namespace App\Http\Controllers;
use App\Models\PembukuanSptTahunan;
use App\Models\PembukuanHutang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
class PembukuanSptHutangController extends Controller {
 private function owner(Request $r,PembukuanSptTahunan $spt): void { abort_unless((int)$spt->user_id===(int)$r->user()->id,404); }
 private function rows($spt) { return DB::table('pembukuan_spt_hutang')->where('spt_id',$spt->id); }
 public static function total(PembukuanSptTahunan $spt): string { return (string)DB::table('pembukuan_spt_hutang')->where('spt_id',$spt->id)->sum('nilai'); }
 private function cutoff($spt): string { return min(sprintf('%04d-12-31',$spt->tahun_pajak),now()->toDateString()); }
 public function index(Request $r,PembukuanSptTahunan $spt) { $this->owner($r,$spt); $rows=$this->rows($spt)->orderBy('sumber')->orderBy('id')->get(); $cutoff=$this->cutoff($spt); $edit=$r->filled('edit')?$this->rows($spt)->where('id',$r->integer('edit'))->firstOrFail():null; return view('pembukuan.spt-tahunan.hutang',compact('spt','rows','cutoff','edit')); }
 public function sync(Request $r,PembukuanSptTahunan $spt) {
 $this->owner($r,$spt);
 DB::transaction(function()use($spt){
 $row=PembukuanSptTahunan::lockForUpdate()->findOrFail($spt->id); abort_unless($row->status==='draft',409); $date=$this->cutoff($row); abort_if($date< sprintf('%04d-01-01',$row->tahun_pajak),422);
 $hutang=PembukuanHutang::query()->whereDate('tanggal_hutang','<=',$date)->withSum(['pembayaran as dibayar_sampai_acuan'=>fn($q)=>$q->whereDate('tanggal_pembayaran','<=',$date)],'nominal_pembayaran')->get();
 $data=[]; foreach($hutang as $h){ $sisa=bcsub((string)$h->nominal_hutang,(string)($h->dibayar_sampai_acuan??0),2); if(bccomp($sisa,'0',2)>0)$data[]=['sumber'=>'hutang','referensi'=>(string)$h->id,'nama'=>$h->nama_kreditur,'tahun'=>(int)$h->tanggal_hutang->format('Y'),'nilai'=>$sisa,'catatan'=>$h->nomor_hutang.' / '.$h->uraian]; }
 $keep=[]; foreach($data as $d){ $key=['spt_id'=>$row->id,'sumber'=>$d['sumber'],'referensi'=>$d['referensi']]; $existing=DB::table('pembukuan_spt_hutang')->where($key)->first(); $d['tanggal_acuan']=$date; $d['updated_at']=now(); if($existing){ DB::table('pembukuan_spt_hutang')->where('id',$existing->id)->update($d); $keep[]=$existing->id; }else{$keep[]=DB::table('pembukuan_spt_hutang')->insertGetId($key+$d+['created_at'=>now()]);} }
 $this->rows($row)->where('sumber','hutang')->whereNotIn('id',$keep)->delete();
 $row->sinkron_hutang=$date; $row->save();
 },5); return redirect()->route('pembukuan.spt-tahunan.hutang',$spt)->with('success','Daftar hutang otomatis diperbarui. Periksa kelengkapan dan kemungkinan duplikasi.'); }
 public function save(Request $r,PembukuanSptTahunan $spt){ $this->owner($r,$spt); $d=$r->validate(['id'=>'nullable|integer|min:1','kode'=>'nullable|string|max:20','nama'=>'required|string|max:255','tahun'=>'nullable|integer|min:1900|max:'.$spt->tahun_pajak,'nilai'=>'required|numeric|min:0.01|max:999999999999999|decimal:0,2','catatan'=>'nullable|string|max:2000']);
 DB::transaction(function()use($spt,$d){ $row=PembukuanSptTahunan::lockForUpdate()->findOrFail($spt->id); abort_unless($row->status==='draft',409); $id=$d['id']??null; unset($d['id']); if($id){$old=$this->rows($row)->where('id',$id)->firstOrFail(); if($old->sumber!=='manual')$d=['kode'=>$d['kode']??null]; else $d['tanggal_acuan']=$this->cutoff($row); $this->rows($row)->where('id',$id)->update($d+['updated_at'=>now()]);}else{$this->rows($row)->insert($d+['spt_id'=>$row->id,'sumber'=>'manual','referensi'=>(string)Str::uuid(),'tanggal_acuan'=>$this->cutoff($row),'created_at'=>now(),'updated_at'=>now()]);} },5); return redirect()->route('pembukuan.spt-tahunan.hutang',$spt)->with('success','Data hutang disimpan.'); }
 public function remove(Request $r,PembukuanSptTahunan $spt,int $hutang){$this->owner($r,$spt); DB::transaction(function()use($spt,$hutang){$row=PembukuanSptTahunan::lockForUpdate()->findOrFail($spt->id);abort_unless($row->status==='draft',409);$this->rows($row)->where('sumber','manual')->where('id',$hutang)->firstOrFail();$this->rows($row)->where('id',$hutang)->delete();},5);return redirect()->route('pembukuan.spt-tahunan.hutang',$spt)->with('success','Hutang manual dihapus.');}
}
