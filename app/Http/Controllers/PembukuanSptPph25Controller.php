<?php
namespace App\Http\Controllers;
use App\Models\PembukuanSptTahunan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
class PembukuanSptPph25Controller extends Controller {
 private function owner(Request $r,PembukuanSptTahunan $spt): void { abort_unless((int)$spt->user_id===(int)$r->user()->id,404); }
 private function rows($spt) { return DB::table('pembukuan_spt_pph25')->where('spt_id',$spt->id); }
 public static function total(PembukuanSptTahunan $spt): string { return (string) DB::table('pembukuan_spt_pph25')->where('spt_id',$spt->id)->where('status','terverifikasi')->sum('nominal'); }
 public function index(Request $r,PembukuanSptTahunan $spt) {
  $this->owner($r,$spt); $rows=$this->rows($spt)->orderBy('masa')->orderBy('id')->get(); $edit=null;
  if($r->filled('edit')) $edit=$this->rows($spt)->where('id',$r->integer('edit'))->where('status','!=','dibatalkan')->firstOrFail();
  return view('pembukuan.spt-tahunan.pph25',compact('spt','rows','edit'));
 }
 public function save(Request $r,PembukuanSptTahunan $spt) {
  $this->owner($r,$spt); $r->merge(['ntpn'=>strtoupper(trim((string)$r->input('ntpn')))]);
  $d=$r->validate(['id'=>'nullable|integer|min:1','ntpn'=>'required|regex:/^[A-Z0-9]{16}$/','masa'=>'required|integer|min:1|max:12','tanggal'=>'required|date_format:Y-m-d|before_or_equal:today','nominal'=>'required|integer|min:1|max:999999999999999','catatan'=>'nullable|string|max:2000','dokumen'=>'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240']);
  if($d['tanggal'] < sprintf('%04d-%02d-01',$spt->tahun_pajak,$d['masa'])) throw \Illuminate\Validation\ValidationException::withMessages(['tanggal'=>'Tanggal pembayaran tidak boleh sebelum masa pajak.']);
  $id=$d['id']??null; unset($d['id'],$d['dokumen']); $path=null;
  try { DB::transaction(function()use($r,$spt,$d,$id,&$path){
   $row=PembukuanSptTahunan::lockForUpdate()->findOrFail($spt->id); abort_unless($row->status==='draft',409);
   $old=$id?$this->rows($row)->where('id',$id)->where('status','!=','dibatalkan')->firstOrFail():null;
   $dup=DB::table('pembukuan_spt_pph25')->where('ntpn',$d['ntpn']); if($id)$dup->where('id','!=',$id);
   if($dup->exists()) throw \Illuminate\Validation\ValidationException::withMessages(['ntpn'=>'NTPN sudah tercatat.']);
   $data=$d+['status'=>'diterima','updated_at'=>now()];
   if($r->hasFile('dokumen')) { $path=$r->file('dokumen')->store('spt-pph25/'.$row->id,'local'); if(!$path) throw new \RuntimeException('Upload gagal.'); $data['dokumen']=$path; }
   if($old) $this->rows($row)->where('id',$id)->update($data); else $this->rows($row)->insert($data+['spt_id'=>$row->id,'created_at'=>now()]);
   PembukuanSptBuktiPotongController::refreshCredit($row); $row->save();
  }); } catch(\Throwable $e) { if($path)Storage::disk('local')->delete($path); if($e instanceof \Illuminate\Database\UniqueConstraintViolationException) throw \Illuminate\Validation\ValidationException::withMessages(['ntpn'=>'NTPN sudah tercatat.']); throw $e; }
  return redirect()->route('pembukuan.spt-tahunan.pph25',$spt)->with('success','Pembayaran PPh 25 disimpan. Verifikasi diperlukan.');
 }
 public function status(Request $r,PembukuanSptTahunan $spt,int $bukti) {
  $this->owner($r,$spt); $d=$r->validate(['status'=>'required|in:terverifikasi,perlu_koreksi,dibatalkan']);
  DB::transaction(function()use($spt,$bukti,$d){
   $row=PembukuanSptTahunan::lockForUpdate()->findOrFail($spt->id); abort_unless($row->status==='draft',409);
   $old=$this->rows($row)->where('id',$bukti)->where('status','!=','dibatalkan')->firstOrFail();
   if($d['status']==='terverifikasi' && (!$old->dokumen || !Storage::disk('local')->exists($old->dokumen))) throw \Illuminate\Validation\ValidationException::withMessages(['dokumen'=>'Unggah dokumen sebelum verifikasi.']);
   $this->rows($row)->where('id',$bukti)->update($d+['updated_at'=>now()]); PembukuanSptBuktiPotongController::refreshCredit($row); $row->save();
  }); return redirect()->route('pembukuan.spt-tahunan.pph25',$spt)->with('success','Status pembayaran PPh 25 diperbarui.');
 }
 public function download(Request $r,PembukuanSptTahunan $spt,int $bukti) {
  $this->owner($r,$spt); $row=$this->rows($spt)->where('id',$bukti)->firstOrFail(); abort_unless($row->dokumen && Storage::disk('local')->exists($row->dokumen),404); return Storage::disk('local')->download($row->dokumen);
 }
}
