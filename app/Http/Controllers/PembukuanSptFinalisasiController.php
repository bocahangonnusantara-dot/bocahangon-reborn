<?php
namespace App\Http\Controllers;
use App\Models\PembukuanSptTahunan;
use App\Models\NotaryPpatProfile;
use App\Services\PembukuanSptTahunanService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
class PembukuanSptFinalisasiController extends Controller {
 private function owner(Request $r,$spt): void {abort_unless((int)$spt->user_id===(int)$r->user()->id,404);}
 private function inspect($spt): array {
  $end=$spt->tahun_pajak.'-12-31'; $p=NotaryPpatProfile::where('user_id',$spt->user_id)->first();
  $identity=['nama'=>(string)($p?->nama_lengkap??''),'npwp'=>preg_replace('/\D/','',(string)($p?->npwp??'')),'alamat'=>(string)($p?->alamat_rumah??'')];
  $checks=['Tahun pajak telah berakhir'=>now()->toDateString()>$end,'Identitas dasar tersedia'=>trim($identity['nama'])!=='' && preg_match('/^\d{15,16}$/',$identity['npwp']) && preg_match('/[1-9]/',$identity['npwp']) && trim($identity['alamat'])!==''];
  $data=['identitas'=>$identity,'tahun'=>$spt->tahun_pajak,'metode'=>$spt->metode,'snapshot'=>$spt->snapshot];
  $service=app(PembukuanSptTahunanService::class); $source=$service->sumber($spt->tahun_pajak);$data['sumber_terkini']=$source;
  $checks['Draft dihitung dan sumber jurnal tidak berubah']=isset($spt->snapshot['hasil'],$spt->snapshot['input'],$spt->snapshot['sumber']) && $spt->snapshot['sumber']==$source;
  foreach(['bukti_potong','pph25','harta','hutang'] as $key){
   $data[$key]=DB::table('pembukuan_spt_'.$key)->where('spt_id',$spt->id)->orderBy('id')->get()->map(fn($x)=>(array)$x)->all();
   if(in_array($key,['harta','hutang'])){
    $checks['Sinkronisasi akhir tahun dan klasifikasi '.$key]=$spt->{'sinkron_'.$key}===$end && collect($data[$key])->every(fn($x)=>$x['tanggal_acuan']===$end && trim((string)$x['kode'])!=='' && ($x['sumber']==='saldo'||!empty($x['tahun'])));
   }else{
    $checks['Dokumen dan status '.$key]=collect($data[$key])->every(fn($x)=>$x['status']==='dibatalkan'||($x['status']==='terverifikasi' && $x['dokumen'] && Storage::disk('local')->exists($x['dokumen'])));
   }
  }
  $data['kredit_bukti']=PembukuanSptBuktiPotongController::totalBukti($spt);$data['kredit_pph25']=PembukuanSptPph25Controller::total($spt);
  $data['harta_total']=PembukuanSptHartaController::total($spt);$data['hutang_total']=PembukuanSptHutangController::total($spt);
  $data['versi']=hash('sha256',json_encode([$spt->getAttributes(),$data],JSON_THROW_ON_ERROR));
  return [$checks,$data];
 }
 private function log($spt,$activity,$note=null): void {DB::table('pembukuan_spt_riwayat')->insert(['spt_id'=>$spt->id,'user_id'=>$spt->user_id,'aktivitas'=>$activity,'catatan'=>$note,'created_at'=>now()]);}
 public function index(Request $r,PembukuanSptTahunan $spt){$this->owner($r,$spt);$checks=[];$data=$spt->arsip_final??[];if($spt->status==='draft')[$checks,$data]=$this->inspect($spt);$history=DB::table('pembukuan_spt_riwayat')->where('spt_id',$spt->id)->orderByDesc('id')->get();return view('pembukuan.spt-tahunan.finalisasi',compact('spt','checks','data','history'));}
 public function finalize(Request $r,PembukuanSptTahunan $spt){$this->owner($r,$spt);$d=$r->validate(['versi'=>'required|string|size:64','identitas'=>'accepted','penghasilan'=>'accepted','metode'=>'accepted','pendukung'=>'accepted','bukan_uji'=>'accepted','cakupan'=>'accepted']);
 DB::transaction(function()use($spt,$d){$row=PembukuanSptTahunan::lockForUpdate()->findOrFail($spt->id);abort_unless($row->status==='draft',409);[$checks,$data]=$this->inspect($row);if(in_array(false,array_map('boolval',$checks),true))throw ValidationException::withMessages(['finalisasi'=>'Checklist sistem belum lengkap.']);abort_unless(hash_equals($data['versi'],$d['versi']),409,'Data berubah. Buka ulang checklist.');
 $hasil=app(PembukuanSptTahunanService::class)->hitung($data['sumber_terkini'],$row->snapshot['input']);$row->snapshot=['input'=>$row->snapshot['input'],'sumber'=>$data['sumber_terkini'],'hasil'=>$hasil];$row->bruto=$hasil['bruto'];$row->pph_terutang=$hasil['pph'];PembukuanSptBuktiPotongController::refreshCredit($row);$data['snapshot']=$row->snapshot;$data['kredit_total']=$row->kredit_pajak;$data['selisih']=$row->selisih_pajak;$data['konfirmasi']=$d; $row->arsip_final=$data;$row->finalisasi_at=now();$row->status='siap_lapor';$row->save();$this->log($row,'finalisasi','Snapshot internal dikunci.');},5);return redirect()->route('pembukuan.spt-tahunan.finalisasi',$spt)->with('success','SPT difinalisasi.');}
 public function report(Request $r,PembukuanSptTahunan $spt){$this->owner($r,$spt);$d=$r->validate(['tanggal_lapor'=>'required|date_format:Y-m-d|after:'.$spt->tahun_pajak.'-12-31|before_or_equal:today','nomor_bpe'=>'required|string|max:150','dokumen'=>'required|file|mimes:pdf,jpg,jpeg,png|max:10240','konfirmasi'=>'accepted']);$path=null;
 try{DB::transaction(function()use($r,$spt,$d,&$path){$row=PembukuanSptTahunan::lockForUpdate()->findOrFail($spt->id);abort_unless($row->status==='siap_lapor' && $row->arsip_final,409);$path=$r->file('dokumen')->store('spt-bpe/'.$row->id,'local');if(!$path)throw new \RuntimeException('Upload gagal.');$row->tanggal_lapor=$d['tanggal_lapor'];$row->nomor_bpe=$d['nomor_bpe'];$row->dokumen_bpe=$path;$row->status='dilaporkan';$row->save();$this->log($row,'pelaporan','BPE dicatat oleh pengguna.');});}catch(\Throwable $e){if($path)Storage::disk('local')->delete($path);throw $e;}return redirect()->route('pembukuan.spt-tahunan.finalisasi',$spt)->with('success','Pelaporan diarsipkan.');}
 public function download(Request $r,PembukuanSptTahunan $spt){$this->owner($r,$spt);abort_unless($spt->status==='dilaporkan' && $spt->dokumen_bpe && Storage::disk('local')->exists($spt->dokumen_bpe),404);return Storage::disk('local')->download($spt->dokumen_bpe);}
 public function pdf(Request $r,PembukuanSptTahunan $spt){$this->owner($r,$spt);abort_unless($spt->arsip_final && in_array($spt->status,['siap_lapor','dilaporkan']),409);return \Barryvdh\DomPDF\Facade\Pdf::loadView('pembukuan.spt-tahunan.rekap-final',['spt'=>$spt,'data'=>$spt->arsip_final])->download('Rekap-SPT-'.$spt->tahun_pajak.'.pdf');}
}
