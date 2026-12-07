<?php
namespace App\Http\Controllers;
use App\Models\AktaDraft;
use App\Models\Employee;
use App\Services\Tenancy\EmployeeTenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
final class AktaDraftController extends Controller {
 private function tenant(): int { return app(EmployeeTenant::class)->resolve(); }
 public function index(Request $request) {
  $validated=$request->validate(['q'=>'nullable|string|max:200']);
  $q=trim($validated['q']??'');
  $base=AktaDraft::where('tenant_id',$this->tenant())->where('created_by',$request->user()->id)->where('mode','master')->where('layanan_id',92)->where('jenis_dokumen','minuta')->where('status','draft');
  $total=(clone $base)->count();
  if($q!=='') {
   $pattern='%'.str_replace(['!','%','_'],['!!','!%','!_'],$q).'%';
   $base->where(function($query) use ($pattern) {
    $query->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(data_formulir, '$.perseroan.nama')) LIKE ? ESCAPE '!'",[$pattern])
      ->orWhereRaw("JSON_UNQUOTE(JSON_EXTRACT(data_formulir, '$.kepala_akta.nomor')) LIKE ? ESCAPE '!'",[$pattern]);
   });
  }
  $drafts=$base->orderByDesc('updated_at')->orderByDesc('id')->paginate(20)->withQueryString();
  return response()->view('layanan.akta-draft-index',compact('drafts','total','q'))->header('Cache-Control','private, no-store');
 }
 public function show(Request $request,string $uuid) {
  $draft=AktaDraft::where('tenant_id',$this->tenant())->where('created_by',$request->user()->id)->where('mode','master')->where('uuid',$uuid)->firstOrFail();
  return response()->view('layanan.akta-draft-preview',compact('draft'))->header('Cache-Control','private, no-store');
 }
 private function editable(Request $request, string $uuid) {
  return AktaDraft::where('tenant_id',$this->tenant())->where('created_by',$request->user()->id)->where('mode','master')->where('layanan_id',92)->where('jenis_dokumen','minuta')->where('status','draft')->where('uuid',$uuid);
 }
 public function destroy(Request $request,string $uuid) {
  $v=$request->validate(['version'=>'required|integer|min:1|max:4294967295']);
  DB::transaction(function() use ($request,$uuid,$v) {
   $draft=$this->editable($request,$uuid)->lockForUpdate()->firstOrFail();
   abort_if((int)$draft->version !== (int)$v['version'],409,'Versi draft berubah. Muat ulang daftar.');
   $draft->delete();
  });
  return response()->json(['message'=>'Draft berhasil dihapus.']);
 }
 public function edit(Request $request,string $uuid) {
  $draft=$this->editable($request,$uuid)->firstOrFail();
  return response()->json(['uuid'=>$draft->uuid,'version'=>$draft->version,'data_formulir'=>$draft->data_formulir])->header('Cache-Control','private, no-store');
 }
 public function update(Request $request,string $uuid) {
  $original=$this->editable($request,$uuid)->firstOrFail();
  abort_if(strlen($request->getContent())>2000000,413);
  $v=$request->validate(['version'=>'required|integer|min:1|max:4294967294']);
  $data=$this->validatedData($request,$this->tenant(),false,$original->data_formulir);
  $changed=$this->editable($request,$uuid)->where('version',$v['version'])->update([
   'data_formulir'=>json_encode($data,JSON_THROW_ON_ERROR|JSON_UNESCAPED_UNICODE),
   'version'=>DB::raw('version + 1'),'updated_by'=>$request->user()->id,'updated_at'=>now()
  ]);
  abort_unless($changed===1,409,'Versi draft berubah. Muat ulang sebelum menyimpan.');
  return response()->json(['preview_url'=>route('layanan.akta-drafts.show',$uuid),'version'=>(int)$v['version']+1])->header('Cache-Control','private, no-store');
 }
 private function validatedData(Request $request,int $tenant,bool $create,array $original=[]): array {
  abort_if(strlen($request->getContent())>2000000,413);
  $keys=['informasi_order','kepala_akta','notaris','penghadap','perseroan','kbli','permodalan','pemegang_saham','pengurus','saksi','penutup_akta'];
  $rules=['data_formulir'=>'required|array:'.implode(',',$keys)];
  if($create) $rules['uuid']='required|uuid';
  foreach($keys as $key) $rules['data_formulir.'.$key]='present|array';
  $rules['data_formulir.kbli']='present|array|max:1559';
  $rules['data_formulir.kbli.*.kode']='required|string|regex:/^\d{5}$/|distinct';
  $rules['data_formulir.saksi']='present|array|size:2';
  $rules['data_formulir.saksi.*.karyawan_id']='nullable|integer';
  $rules['data_formulir.saksi.*.sapaan']='nullable|in:Tuan,Nyonya,Nona';
  $rules['data_formulir.penghadap']='present|array|min:2|max:100';
  $rules['data_formulir.penghadap.*']='required|array';
  $rules['data_formulir.penghadap.*.id']='required|string|regex:/^\d+$/|distinct|max:30';
  $rules['data_formulir.penghadap.*.klien_id']='nullable|integer|min:1|max:'.PHP_INT_MAX;
  $validated=$request->validate($rules); $data=$validated['data_formulir'];
  $previous=[];
  foreach(($original['penghadap']??[]) as $p) $previous[(string)($p['id']??'')]=$p;
  foreach($data['penghadap'] as &$p){
   $id=$p['klien_id']??null;
   unset($p['klien_id'],$p['sumber_identitas']);
   if($id===null || $id===''){ $p['klien_id']=null; $p['sumber_identitas']='manual'; continue; }
   $id=(string)(int)$id;
   $prior=$previous[(string)$p['id']]??[];
   if($create || (string)($prior['klien_id']??'')!==$id){
    app(\App\Services\Akta\ClientIdentityService::class)->snapshot((int)$id);
   }
   $p['klien_id']=$id; $p['sumber_identitas']='referensi_klien';
  } unset($p);
  $data['informasi_order']=['mode'=>'master'];
  // Identity is authoritative on create; historical identity is immutable on edit.
  $prior=$original['notaris']??[];
  if (!$create && (trim((string)($prior['nama']??''))!=='' || trim((string)($prior['kedudukan']??''))!=='')) {
   $data['notaris']=$prior;
  } else {
   $data['notaris']=app(\App\Services\Akta\NotaryIdentityService::class)->snapshot($tenant);
  }
  abort_unless(DB::table('layanan')->where('id',92)->where('aktif',1)->exists(),404);
  $master=json_decode(file_get_contents(public_path('data/kbli-2025.json')),true,512,JSON_THROW_ON_ERROR); $map=[];
  foreach($master as $r) $map[(string)$r['code']]=$r;
  foreach($data['kbli'] as &$r){$code=$r['kode']; if(!isset($map[$code])) throw ValidationException::withMessages(['kbli'=>'Kode KBLI tidak ditemukan.']); $r=['kode'=>$code,'judul'=>$map[$code]['title'],'uraian'=>$map[$code]['description']??''];} unset($r);
  $seen=[];
  foreach($data['saksi'] as $index=>&$s){$id=$s['karyawan_id']??null;$sapaan=$s['sapaan']??null;$s=['karyawan_id'=>$id,'sapaan'=>$sapaan];if(!$id)continue;
   if(isset($seen[$id]))throw ValidationException::withMessages(['saksi'=>'Kedua saksi harus berbeda.']);$seen[$id]=true;
   $prior=$original['saksi'][$index]??[];
   if(!$create && (string)($prior['karyawan_id']??'')===(string)$id){$s=$prior;$s['sapaan']=$sapaan;continue;}
   $e=Employee::where('tenant_id',$tenant)->where('status','Aktif')->with(['province','regency','district','village'])->findOrFail($id);
   foreach(['nama','tempat_lahir','kewarganegaraan','pekerjaan','nik','jalan','rt','rw'] as $k)$s[$k]=$e->$k;
   $s['tanggal_lahir']=$e->tanggal_lahir?->format('d-m-Y');foreach(['provinsi'=>'province','kabupaten'=>'regency','kecamatan'=>'district','desa'=>'village'] as $k=>$rel)$s[$k]=$e->$rel?->name;
  }unset($s);
  return $data;
 }
 public function store(Request $request) {
  $tenant=$this->tenant(); $user=$request->user()->id;
  $data=$this->validatedData($request,$tenant,true);
  $uuid=$request->input('uuid');
  $now=now();
  DB::table('akta_drafts')->insertOrIgnore(['uuid'=>$uuid,'tenant_id'=>$tenant,'layanan_id'=>92,'jenis_dokumen'=>'minuta','mode'=>'master','status'=>'draft','judul'=>'Minuta Akta Pendirian PT PMDN','data_formulir'=>json_encode($data,JSON_THROW_ON_ERROR|JSON_UNESCAPED_UNICODE),'schema_version'=>1,'version'=>1,'created_by'=>$user,'updated_by'=>$user,'created_at'=>$now,'updated_at'=>$now]);
  $draft=AktaDraft::where('uuid',$uuid)->where('tenant_id',$tenant)->where('created_by',$user)->where('mode','master')->firstOrFail();
  abort_unless($draft->data_formulir==$data,409,'Permintaan sudah tersimpan dengan data berbeda. Buka kembali preview draft.');
  return response()->json(['preview_url'=>route('layanan.akta-drafts.show',$uuid)])->header('Cache-Control','private, no-store');
 }
}