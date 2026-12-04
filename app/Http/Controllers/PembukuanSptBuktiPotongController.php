<?php
namespace App\Http\Controllers;
use App\Models\PembukuanSptTahunan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
class PembukuanSptBuktiPotongController extends Controller {
 private function owner(Request $r,PembukuanSptTahunan $spt): void { abort_unless((int)$spt->user_id===(int)$r->user()->id,404); }
 private function rows($spt) { return DB::table('pembukuan_spt_bukti_potong')->where('spt_id',$spt->id); }
 public static function totalBukti(PembukuanSptTahunan $spt): string {
  return (string) DB::table('pembukuan_spt_bukti_potong')->where('spt_id',$spt->id)->where('status','terverifikasi')->sum('potongan');
 }
 public static function refreshCredit(PembukuanSptTahunan $spt): void {
  $credit=bcadd(self::totalBukti($spt),PembukuanSptPph25Controller::total($spt),2);
  $spt->kredit_pajak=$credit;
  $spt->selisih_pajak=$spt->pph_terutang===null?null:bcsub((string)$spt->pph_terutang,$credit,2);
 }
 public function index(Request $r,PembukuanSptTahunan $spt) {
  $this->owner($r,$spt); $rows=$this->rows($spt)->orderBy('masa')->orderBy('id')->get(); $edit=null;
  if($r->filled('edit')) $edit=$this->rows($spt)->where('id',$r->integer('edit'))->where('status','!=','dibatalkan')->firstOrFail();
  return view('pembukuan.spt-tahunan.bukti-potong',compact('spt','rows','edit'));
 }
 public function save(Request $r,PembukuanSptTahunan $spt) {
  $this->owner($r,$spt); $r->merge(['npwp'=>preg_replace('/[.\-\s]/','',(string)$r->input('npwp'))]);
  $d=$r->validate(['id'=>'nullable|integer|min:1','nomor'=>'required|string|max:150','pemotong'=>'required|string|max:255','npwp'=>'required|regex:/^[0-9]{15,16}$/','jenis'=>'required|in:21,23','profesi'=>'required|in:notaris,ppat','masa'=>'required|integer|min:1|max:12','tanggal'=>'required|date_format:Y-m-d|before_or_equal:today','bruto'=>'required|integer|min:1|max:999999999999999','dpp'=>'required|integer|min:1|lte:bruto','tarif'=>'required|numeric|min:0|max:100|decimal:0,4','potongan'=>'required|integer|min:1|lte:dpp','catatan'=>'nullable|string|max:2000','dokumen'=>'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240']);
  $id=$d['id']??null; unset($d['id'],$d['dokumen']); $path=null;
  try { DB::transaction(function()use($r,$spt,$d,$id,&$path){
   $row=PembukuanSptTahunan::lockForUpdate()->findOrFail($spt->id); abort_unless($row->status==='draft',409);
   $old=$id?$this->rows($row)->where('id',$id)->where('status','!=','dibatalkan')->firstOrFail():null;
   $dup=$this->rows($row)->where('npwp',$d['npwp'])->where('nomor',$d['nomor']); if($id)$dup->where('id','!=',$id);
   if($dup->exists()) throw \Illuminate\Validation\ValidationException::withMessages(['nomor'=>'Nomor bukti potong sudah tercatat.']);
   $data=$d+['status'=>'diterima','updated_at'=>now()];
   if($r->hasFile('dokumen')) { $path=$r->file('dokumen')->store('spt-bukti-potong/'.$row->id,'local'); if(!$path) throw new \RuntimeException('Upload gagal.'); $data['dokumen']=$path; }
   if($old) $this->rows($row)->where('id',$id)->update($data); else $this->rows($row)->insert($data+['spt_id'=>$row->id,'created_at'=>now()]);
   self::refreshCredit($row); $row->save();
  }); } catch(\Throwable $e) { if($path)Storage::disk('local')->delete($path); throw $e; }
  return redirect()->route('pembukuan.spt-tahunan.bukti-potong',$spt)->with('success','Bukti potong disimpan. Verifikasi diperlukan.');
 }
 public function status(Request $r,PembukuanSptTahunan $spt,int $bukti) {
  $this->owner($r,$spt); $d=$r->validate(['status'=>'required|in:terverifikasi,perlu_koreksi,dibatalkan']);
  DB::transaction(function()use($spt,$bukti,$d){
   $row=PembukuanSptTahunan::lockForUpdate()->findOrFail($spt->id); abort_unless($row->status==='draft',409);
   $old=$this->rows($row)->where('id',$bukti)->where('status','!=','dibatalkan')->firstOrFail();
   if($d['status']==='terverifikasi' && (!$old->dokumen || !Storage::disk('local')->exists($old->dokumen))) throw \Illuminate\Validation\ValidationException::withMessages(['dokumen'=>'Unggah dokumen sebelum verifikasi.']);
   $this->rows($row)->where('id',$bukti)->update($d+['updated_at'=>now()]); self::refreshCredit($row); $row->save();
  }); return redirect()->route('pembukuan.spt-tahunan.bukti-potong',$spt)->with('success','Status bukti potong diperbarui.');
 }
 public function download(Request $r,PembukuanSptTahunan $spt,int $bukti) {
  $this->owner($r,$spt); $row=$this->rows($spt)->where('id',$bukti)->firstOrFail(); abort_unless($row->dokumen && Storage::disk('local')->exists($row->dokumen),404); return Storage::disk('local')->download($row->dokumen);
 }
}
