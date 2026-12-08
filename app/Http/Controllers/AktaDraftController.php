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
  $validated=$request->validate(['q'=>'nullable|string|max:200','layanan_id'=>'nullable|integer|min:1']);
  $q=trim($validated['q']??'');
  $base=AktaDraft::where('tenant_id',$this->tenant())->where('created_by',$request->user()->id)->where('mode','master')->where('jenis_dokumen','minuta')->where('status','draft');
  $total=(clone $base)->count();
  $layananId=(int)($validated['layanan_id']??0);
  $options=(clone $base)->select('layanan_id')->distinct()->orderBy('layanan_id')->pluck('layanan_id');
  $catalog=config('master-akta-m1',[]);
   if($layananId) {
    abort_unless(($catalog[$layananId]['akta']??false) === true,404);
    $base->where('layanan_id',$layananId);
    $total=(clone $base)->count();
   }
  if($q!=='') {
   $pattern='%'.str_replace(['!','%','_'],['!!','!%','!_'],$q).'%';
   $base->where(function($query) use ($pattern) {
    $query->whereRaw("judul LIKE ? ESCAPE '!'",[$pattern])
      ->orWhereRaw("JSON_UNQUOTE(JSON_EXTRACT(data_formulir, '$.identitas_entitas.nama')) LIKE ? ESCAPE '!'",[$pattern])
      ->orWhereRaw("JSON_UNQUOTE(JSON_EXTRACT(data_formulir, '$.perseroan.nama')) LIKE ? ESCAPE '!'",[$pattern])
      ->orWhereRaw("JSON_UNQUOTE(JSON_EXTRACT(data_formulir, '$.kepala_akta.nomor')) LIKE ? ESCAPE '!'",[$pattern]);
   });
  }
  $drafts=$base->orderByDesc('updated_at')->orderByDesc('id')->paginate(20)->withQueryString();
  return response()->view('layanan.akta-draft-index',compact('drafts','total','q','layananId','options','catalog'))->header('Cache-Control','private, no-store');
 }
 public function show(Request $request,string $uuid) {
  $draft=$this->documentDraftQuery($request,$uuid)->firstOrFail();
  $documents=$this->documentQuery($draft)->orderByDesc('versi_dokumen')->orderByDesc('id')->get();
  $printEvents=DB::table('akta_document_print_events')->where('tenant_id',$draft->tenant_id)->where('akta_draft_id',$draft->id)->whereIn('akta_document_id',$documents->pluck('id'))->orderByDesc('id')->limit(50)->get();
  if ((int)$draft->layanan_id !== 92) {
   $engine=app(\App\Services\Akta\UniversalAktaFormEngine::class);
   $descriptor=$engine->describe((int)$draft->layanan_id);
   $sections=$engine->restoreDraftData((int)$draft->layanan_id,['layanan_id'=>(int)$draft->layanan_id,'schema_version'=>(int)$draft->schema_version,'data_formulir'=>$draft->data_formulir]);
   return response()->view('layanan.akta-draft-preview-universal',compact('draft','descriptor','sections','documents','printEvents'))->header('Cache-Control','private, no-store');
  }
  return response()->view('layanan.akta-draft-preview',compact('draft','documents','printEvents'))->header('Cache-Control','private, no-store');
 }
 private function editable(Request $request, string $uuid) {
  return AktaDraft::where('tenant_id',$this->tenant())->where('created_by',$request->user()->id)->where('mode','master')->where('layanan_id',92)->where('jenis_dokumen','minuta')->where('status','draft')->where('uuid',$uuid);
 }
 private function documentDraftQuery(Request $request,string $uuid) {
  $ids=[];
  foreach(config('master-akta-m1',[]) as $id=>$entry) {
   if (($entry['akta']??false)===true) $ids[]=(int)$id;
  }
  return AktaDraft::where('tenant_id',$this->tenant())->where('created_by',$request->user()->id)->where('mode','master')->where('jenis_dokumen','minuta')->where('status','draft')->where('uuid',$uuid)->whereIn('layanan_id',$ids);
 }
 private function documentQuery(AktaDraft $draft) {
  return \App\Models\AktaDocument::where('tenant_id',$draft->tenant_id)->where('akta_draft_id',$draft->id)->where('jenis_dokumen','minuta');
 }
 public function downloadWord(Request $request,string $uuid,string $documentUuid) {
  $draft=$this->documentDraftQuery($request,$uuid)->firstOrFail();
  $document=$this->documentQuery($draft)->where('uuid',$documentUuid)->firstOrFail();
  if ($request->boolean('print_ready')) {
   abort_unless($this->wordTemplateAvailable($draft),409,'Template belum didukung untuk siap cetak.');
   abort_unless($document->status==='siap_cetak' && (int)$document->versi_data===(int)$draft->version,409,'Penetapan siap cetak sudah tidak berlaku. Muat ulang halaman.');
   abort_unless($this->documentQuery($draft)->where('status','siap_cetak')->count()===1,409,'Status siap cetak tidak konsisten.');
  }
  $storage=app(\App\Services\Akta\AktaDocumentStorageService::class);
  $expected=$storage->path((int)$draft->tenant_id,$draft->uuid,'minuta',(int)$document->versi_dokumen,$document->uuid);
  abort_unless($document->storage_path===$expected,409,'Lokasi dokumen tidak valid.');
  $disk=$storage->disk();
  abort_unless($disk->exists($expected),404,'File dokumen tidak tersedia.');
  $file=$disk->path($expected);
  try { $meta=$storage->inspect($file); }
  catch (\Throwable $e) { report($e); abort(409,'Integritas dokumen tidak valid.'); }
  abort_unless((int)$document->ukuran_file===$meta['ukuran_file'] && hash_equals(strtolower((string)$document->sha256),$meta['sha256']) && $document->mime_type===$meta['mime_type'],409,'Integritas dokumen tidak sesuai.');
  $name=((int)$draft->layanan_id===92?'Minuta-PT-PMDN-v':'Minuta-Layanan-'.(int)$draft->layanan_id.'-v').(int)$document->versi_data.'-doc'.(int)$document->versi_dokumen.'-'.($document->mode_dokumen==='dengan_nomor'?'dengan_nomor':'tanpa_nomor').'.docx';
  return response()->download($file,$name,['Cache-Control'=>'private, no-store','Content-Type'=>$meta['mime_type'],'X-Content-Type-Options'=>'nosniff']);
 }
 private function clearPrintReady(AktaDraft $draft, int $actor, string $event): void {
  foreach ($this->documentQuery($draft)->where('status','siap_cetak')->lockForUpdate()->get() as $doc) {
   DB::table('akta_documents')->where('id',$doc->id)->update(['status'=>'draft','siap_cetak_by'=>null,'siap_cetak_at'=>null,'updated_at'=>now()]);
   $this->printEvent($draft,$doc,$actor,$event);
  }
 }
 private function printEvent(AktaDraft $draft, $doc, int $actor, string $event): void {
  DB::table('akta_document_print_events')->insert(['tenant_id'=>$draft->tenant_id,'akta_draft_id'=>$draft->id,'akta_document_id'=>$doc->id,'user_id'=>$actor,'event'=>$event,'created_at'=>now()]);
 }
 public function printReady(Request $request,string $uuid,string $documentUuid) {
  $v=$request->validate(['version'=>'required|integer|min:1','action'=>'required|in:set,cancel']);
  DB::transaction(function() use ($request,$uuid,$documentUuid,$v) {
   $draft=$this->editable($request,$uuid)->lockForUpdate()->firstOrFail();
   abort_unless((int)$draft->version===(int)$v['version'],409,'Versi draft berubah.');
   $doc=$this->documentQuery($draft)->where('uuid',$documentUuid)->lockForUpdate()->firstOrFail();
   $actor=(int)$request->user()->id;
   if ($v['action']==='cancel') {
    abort_unless($doc->status==='siap_cetak',409,'Dokumen tidak berstatus siap cetak.');
    $this->clearPrintReady($draft,$actor,'cancel');
    return;
   }
   abort_unless((int)$doc->versi_data===(int)$draft->version && in_array($doc->status,['draft','siap_cetak'],true),409,'Dokumen bukan versi data terkini.');
   $storage=app(\App\Services\Akta\AktaDocumentStorageService::class);
   $path=$storage->path((int)$draft->tenant_id,$draft->uuid,'minuta',(int)$doc->versi_dokumen,$doc->uuid);
   abort_unless($doc->storage_path===$path && $storage->disk()->exists($path),409,'File tidak tersedia.');
   try { $meta=$storage->inspect($storage->disk()->path($path)); }
   catch (\Throwable $e) { report($e); abort(409,'Integritas dokumen tidak valid.'); }
   abort_unless(hash_equals(strtolower((string)$doc->sha256),$meta['sha256']) && (int)$doc->ukuran_file===$meta['ukuran_file'] && $doc->mime_type===$meta['mime_type'],409,'Integritas dokumen tidak sesuai.');
   if ($doc->status==='siap_cetak') return;
   $this->clearPrintReady($draft,$actor,'replace');
   DB::table('akta_documents')->where('id',$doc->id)->update(['status'=>'siap_cetak','siap_cetak_by'=>$actor,'siap_cetak_at'=>now(),'updated_at'=>now()]);
   $this->printEvent($draft,$doc,$actor,'set');
  });
  return redirect()->route('layanan.akta-drafts.show',$uuid)->with('print_ready_success','Status siap cetak diperbarui.');
 }
 public function uploadRevision(Request $request,string $uuid) {
  $draft=$this->documentDraftQuery($request,$uuid)->firstOrFail();
  $v=$request->validate(['version'=>'required|integer|min:1','source_uuid'=>'required|uuid','word_file'=>'required|file|max:20480','catatan_revisi'=>'nullable|string|max:2000']);
  abort_unless((int)$draft->version===(int)$v['version'],409,'Versi draft berubah.');
  $source=$this->documentQuery($draft)->where('uuid',$v['source_uuid'])->firstOrFail();
  abort_unless((int)$source->versi_data===(int)$draft->version,409,'Dokumen sumber bukan versi data terkini.');
  $upload=$request->file('word_file');
  abort_unless(strtolower($upload->getClientOriginalExtension())==='docx',422,'Gunakan DOCX.');
  $file=$upload->getRealPath();
  $storage=app(\App\Services\Akta\AktaDocumentStorageService::class);
  $disk=$storage->disk();
  try { $meta=app(\App\Services\Akta\AktaRevisionValidator::class)->inspect($file); }
  catch (\RuntimeException $e) { throw ValidationException::withMessages(['word_file'=>'DOCX tidak valid atau tidak didukung.']); }
  $path=null; $docUuid=(string)\Illuminate\Support\Str::uuid();
  try {
   DB::transaction(function() use ($request,$uuid,$v,$file,$meta,$storage,$disk,$docUuid,&$path) {
    $locked=$this->documentDraftQuery($request,$uuid)->lockForUpdate()->firstOrFail();
    abort_unless((int)$locked->version===(int)$v['version'],409,'Versi draft berubah.');
    $source=$this->documentQuery($locked)->where('uuid',$v['source_uuid'])->firstOrFail();
    abort_unless((int)$source->versi_data===(int)$locked->version && in_array($source->mode_dokumen,['tanpa_nomor','dengan_nomor'],true),409);
    $sourcePath=$storage->path((int)$locked->tenant_id,$locked->uuid,'minuta',(int)$source->versi_dokumen,$source->uuid);
    abort_unless($source->storage_path===$sourcePath && $disk->exists($sourcePath),409,'Dokumen sumber tidak tersedia.');
    $sourceMeta=$storage->inspect($disk->path($sourcePath));
    abort_unless(hash_equals($source->sha256,$sourceMeta['sha256']) && (int)$source->ukuran_file===$sourceMeta['ukuran_file'] && $source->mime_type===$sourceMeta['mime_type'],409,'Integritas sumber tidak sesuai.');
    $version=1+(int)$this->documentQuery($locked)->max('versi_dokumen');
    $candidate=$storage->path((int)$locked->tenant_id,$locked->uuid,'minuta',$version,$docUuid);
    if ($disk->exists($candidate)) throw new \RuntimeException('Path collision');
    $path=$candidate; $stream=fopen($file,'rb');
    if (!$stream) throw new \RuntimeException('Cannot read upload');
    try { if (!$disk->put($path,$stream,['visibility'=>'private'])) throw new \RuntimeException('Cannot store upload'); }
    finally { if (is_resource($stream)) fclose($stream); }
    if ($storage->inspect($disk->path($path))!==$meta) throw new \RuntimeException('Integrity mismatch');
    DB::table('akta_documents')->insert($meta+['uuid'=>$docUuid,'tenant_id'=>$locked->tenant_id,'akta_draft_id'=>$locked->id,'jenis_dokumen'=>'minuta','versi_dokumen'=>$version,'versi_data'=>$locked->version,'mode_dokumen'=>$source->mode_dokumen,'sumber_dokumen'=>'upload','dokumen_sumber_id'=>$source->id,'catatan_revisi'=>$v['catatan_revisi']??null,'nama_file'=>'Minuta-Revisi-v'.$version.'.docx','storage_path'=>$path,'status'=>'draft','created_by'=>$request->user()->id,'created_at'=>now(),'updated_at'=>now()]);
   });
  } catch (\Throwable $e) {
   if ($path!==null) { try { if (!DB::table('akta_documents')->where('uuid',$docUuid)->exists() && $disk->exists($path)) $disk->delete($path); } catch (\Throwable $cleanup) { report($cleanup); } }
   throw $e;
  }
  return redirect()->route('layanan.akta-drafts.show',$uuid)->with('success','Word hasil revisi tersimpan.');
 }
 private function wordDraft(Request $request,string $uuid) {
  return AktaDraft::where('tenant_id',$this->tenant())->where('created_by',$request->user()->id)->where('mode','master')->where('jenis_dokumen','minuta')->where('status','draft')->where('uuid',$uuid)->firstOrFail();
 }
 private function wordDispatcher(): \App\Services\Akta\AktaWordTemplateDispatcher {
  return new \App\Services\Akta\AktaWordTemplateDispatcher(config('master-akta-word-registry',[]));
 }
 private function wordTemplateAvailable(AktaDraft $draft): bool {
  $id=(int)$draft->layanan_id;
  $entry=config('master-akta-word-registry',[])[$id]??[];
  return $id===92 && (int)$draft->schema_version===1 && ($entry['layanan_id']??null)===$id && ($entry['legacy_generator']??false)===true;
 }
 public function word(Request $request,string $uuid) {
  $v=$request->validate(['mode'=>'required|in:tanpa_nomor,dengan_nomor','version'=>'required|integer|min:1']);
  $draft=$this->wordDraft($request,$uuid);
  abort_if((int)$draft->version !== (int)$v['version'],409,'Versi draft berubah. Muat ulang preview.');
  abort_unless($this->wordTemplateAvailable($draft),422,'Template redaksi akta belum tersedia atau schema tidak didukung.');
  $snapshot=$draft->data_formulir;
  $result=$this->wordDispatcher()->render((int)$draft->layanan_id,(int)$draft->schema_version,$snapshot,$v['mode']);
  if (!$result['ready'] || !empty($result['errors'])) {
   return back()->withErrors(['word'=>'Draft belum siap untuk generate Word. Periksa kembali data minuta.']);
  }
  $storage=app(\App\Services\Akta\AktaDocumentStorageService::class);
  $disk=$storage->disk();
  $file=tempnam(storage_path('app/private'),'minuta-');
  if ($file===false) throw new \RuntimeException('Tidak dapat membuat file sementara.');
  $path=null; $documentUuid=(string)\Illuminate\Support\Str::uuid(); $committed=false;
  try {
   app(\App\Services\Akta\MinutaWordFormatterService::class)->write($result,$snapshot,$file);
   $meta=$storage->inspect($file);
   $name=DB::transaction(function() use ($request,$uuid,$v,$draft,$snapshot,$storage,$disk,$file,$meta,$documentUuid,&$path) {
    $locked=$this->editable($request,$uuid)->lockForUpdate()->firstOrFail();
    abort_if((int)$locked->version !== (int)$v['version'] || $locked->data_formulir !== $snapshot || (int)$locked->schema_version !== (int)$draft->schema_version,409,'Versi draft berubah. Muat ulang preview.');
    $version=1+(int)DB::table('akta_documents')->where('akta_draft_id',$locked->id)->where('jenis_dokumen','minuta')->max('versi_dokumen');
    $candidate=$storage->path((int)$locked->tenant_id,$locked->uuid,'minuta',$version,$documentUuid);
    if ($disk->exists($candidate)) throw new \RuntimeException('Document path already exists');
    $path=$candidate;
    $stream=fopen($file,'rb');
    if ($stream===false) throw new \RuntimeException('Cannot read temporary document');
    try { if (!$disk->put($path,$stream,['visibility'=>'private'])) throw new \RuntimeException('Cannot store document'); }
    finally { if (is_resource($stream)) fclose($stream); }
    $stored=$storage->inspect($disk->path($path));
    if ($stored!==$meta) throw new \RuntimeException('Stored document integrity mismatch');
    $name='Minuta-PT-PMDN-v'.$locked->version.'-doc'.$version.'-'.$v['mode'].'.docx';
    DB::table('akta_documents')->insert($meta+[
     'uuid'=>$documentUuid,'tenant_id'=>$locked->tenant_id,'akta_draft_id'=>$locked->id,
     'jenis_dokumen'=>'minuta','versi_dokumen'=>$version,'versi_data'=>$locked->version,
     'mode_dokumen'=>$v['mode'],'sumber_dokumen'=>'generate','nama_file'=>$name,
     'storage_path'=>$path,'status'=>'draft','created_by'=>$request->user()->id,
     'created_at'=>now(),'updated_at'=>now()
    ]);
    return $name;
   });
   $committed=true;
   return response()->download($file,$name,['Cache-Control'=>'private, no-store','Content-Type'=>$meta['mime_type']])->deleteFileAfterSend(true);
  } catch (\Throwable $e) {
   if (!$committed && $path!==null) {
    try { if (!DB::table('akta_documents')->where('uuid',$documentUuid)->exists() && $disk->exists($path)) $disk->delete($path); }
    catch (\Throwable $cleanup) { report($cleanup); }
   }
   if (is_file($file)) unlink($file);
   throw $e;
  }
 }
 public function readiness(Request $request,string $uuid) {
  $v=$request->validate(['mode'=>'required|in:tanpa_nomor,dengan_nomor']);
  $draft=$this->wordDraft($request,$uuid);
  if (!$this->wordTemplateAvailable($draft)) {
   return response()->json(['ready'=>false,'mode'=>$v['mode'],'hari'=>null,'errors'=>['template'=>['Template redaksi akta belum tersedia atau schema tidak didukung.']],'warnings'=>[],'version'=>$draft->version])->header('Cache-Control','private, no-store');
  }
  $result=$this->wordDispatcher()->readiness((int)$draft->layanan_id,(int)$draft->schema_version,$draft->data_formulir,$v['mode']);
  return response()->json($result+['version'=>$draft->version])->header('Cache-Control','private, no-store');
 }
 public function destroy(Request $request,string $uuid) {
  $v=$request->validate(['version'=>'required|integer|min:1|max:4294967295']);
  DB::transaction(function() use ($request,$uuid,$v) {
   $draft=AktaDraft::where('tenant_id',$this->tenant())->where('created_by',$request->user()->id)->where('mode','master')->where('jenis_dokumen','minuta')->where('status','draft')->where('uuid',$uuid)->lockForUpdate()->firstOrFail();
   abort_if((int)$draft->version !== (int)$v['version'],409,'Versi draft berubah. Muat ulang daftar.');
   abort_if(DB::table('akta_documents')->where('akta_draft_id',$draft->id)->exists(),409,'Draft memiliki riwayat dokumen dan tidak dapat dihapus.');
   abort_if(DB::table('akta_document_print_events')->where('akta_draft_id',$draft->id)->exists(),409,'Draft memiliki riwayat cetak dan tidak dapat dihapus.');
   abort_unless($draft->delete(),409,'Draft tidak dapat dihapus.');
  });
  return response()->json(['message'=>'Draft berhasil dihapus.']);
 }
 public function edit(Request $request,string $uuid) {
  $draft=AktaDraft::where('tenant_id',$this->tenant())->where('created_by',$request->user()->id)->where('mode','master')->where('jenis_dokumen','minuta')->where('status','draft')->where('uuid',$uuid)->firstOrFail();
  if ((int)$draft->layanan_id===92) return response()->json(['uuid'=>$draft->uuid,'version'=>$draft->version,'data_formulir'=>$draft->data_formulir])->header('Cache-Control','private, no-store');
  return response()->json(['uuid'=>$draft->uuid,'version'=>(int)$draft->version,'layanan_id'=>(int)$draft->layanan_id,'schema_version'=>(int)$draft->schema_version,'data_formulir'=>$draft->data_formulir])->header('Cache-Control','private, no-store');
 }
 private function updateUniversal(Request $request,string $uuid) {
  abort_if(strlen($request->getContent())>2000000,413);
  abort_unless($request->isJson(),415);
  $v=$request->validate(['version'=>'required|integer|min:1|max:4294967294','layanan_id'=>'required|integer|min:1','schema_version'=>'required|integer|min:1','data_formulir'=>'required|array']);
  try { $raw=json_decode($request->getContent(),true,512,JSON_THROW_ON_ERROR); }
  catch (\JsonException $e) { throw ValidationException::withMessages(['data_formulir'=>'JSON tidak valid.']); }
  $id=(int)$v['layanan_id']; abort_if($id===92,422);
  $query=AktaDraft::where('tenant_id',$this->tenant())->where('created_by',$request->user()->id)->where('mode','master')->where('jenis_dokumen','minuta')->where('status','draft')->where('uuid',$uuid)->where('layanan_id',$id);
  DB::transaction(function() use($query,$request,$v,$raw,$id){
   $locked=(clone $query)->lockForUpdate()->firstOrFail();
   abort_unless((int)$locked->version===(int)$v['version'] && (int)$locked->schema_version===(int)$v['schema_version'],409,'Versi draft berubah. Muat ulang sebelum menyimpan.');
   abort_if($this->documentQuery($locked)->exists(),409,'Draft memiliki dokumen. Perubahan universal belum didukung untuk draft ini.');
   try {
    $payload=app(\App\Services\Akta\UniversalDraftReferenceGuard::class)->check($id,['layanan_id'=>$id,'schema_version'=>(int)$v['schema_version'],'data_formulir'=>$raw['data_formulir']]);
   } catch (\InvalidArgumentException|\OutOfBoundsException $e) { throw ValidationException::withMessages(['data_formulir'=>'Data atau referensi draft tidak valid.']); }
   $changed=(clone $query)->where('version',$v['version'])->update(['data_formulir'=>json_encode($payload['data_formulir'],JSON_THROW_ON_ERROR|JSON_UNESCAPED_UNICODE),'version'=>DB::raw('version + 1'),'updated_by'=>$request->user()->id,'updated_at'=>now()]);
   abort_unless($changed===1,409,'Versi draft berubah.');
  });
  return response()->json(['preview_url'=>route('layanan.akta-drafts.show',$uuid),'version'=>(int)$v['version']+1])->header('Cache-Control','private, no-store');
 }
 public function update(Request $request,string $uuid) {
  if ($request->has('layanan_id')) return $this->updateUniversal($request,$uuid);
  $original=$this->editable($request,$uuid)->firstOrFail();
  abort_if(strlen($request->getContent())>2000000,413);
  $v=$request->validate(['version'=>'required|integer|min:1|max:4294967294']);
  $data=$this->validatedData($request,$this->tenant(),false,$original->data_formulir);
  DB::transaction(function() use ($request,$uuid,$v,$data) {
   $locked=$this->editable($request,$uuid)->lockForUpdate()->firstOrFail();
   abort_unless((int)$locked->version===(int)$v['version'],409,'Versi draft berubah. Muat ulang sebelum menyimpan.');
   $changed=$this->editable($request,$uuid)->where('version',$v['version'])->update([
    'data_formulir'=>json_encode($data,JSON_THROW_ON_ERROR|JSON_UNESCAPED_UNICODE),
    'version'=>DB::raw('version + 1'),'updated_by'=>$request->user()->id,'updated_at'=>now()
   ]);
   abort_unless($changed===1,409,'Versi draft berubah. Muat ulang sebelum menyimpan.');
   $this->clearPrintReady($locked,(int)$request->user()->id,'data_changed');
  });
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
  return $this->representationData($data,$original);
 }
 private function representationData(array $data,array $original): array {
  $fail=static function(string $message): never { throw ValidationException::withMessages(['data_formulir'=>$message]); };
  $previous=[]; foreach($original['penghadap']??[] as $p) $previous[(string)$p['id']]=$p;
  $owners=[];
  foreach($data['penghadap'] as &$p){
   $pid=(string)$p['id']; $caps=$p['kapasitas']??[]; $reps=$p['pihak_diwakili']??[];
   if(!is_array($caps)||!array_is_list($caps)||count($caps)>3||!is_array($reps)||!array_is_list($reps)||count($reps)>100) $fail('Struktur perwakilan tidak valid.');
   foreach($caps as $c) if(!in_array($c,['self','individual','corporate'],true)) $fail('Kapasitas tidak valid.');
   if(count(array_unique($caps))!==count($caps)) $fail('Kapasitas duplikat.');
   if(!$caps||in_array('self',$caps,true)) $owners[$pid]=true;
   $prior=[]; foreach($previous[$pid]['pihak_diwakili']??[] as $r) $prior[(string)$r['id']]=$r;
   $seen=[]; $clean=[];
   foreach($reps as $r){
    if(!is_array($r)) $fail('Pihak diwakili tidak valid.');
    $id=$r['id']??null; $kind=$r['jenis']??null; $source=$r['sumber']??null;
    if(!is_string($id)||!preg_match('/^\d{1,30}$/D',$id)||isset($seen[$id])||!in_array($kind,['individual','corporate'],true)||!in_array($kind,$caps,true)||!in_array($source,['manual','database'],true)) $fail('Referensi pihak diwakili tidak valid.');
    $seen[$id]=true; $client=$r['klien_id']??null;
    if($source==='database'){
     if(!is_scalar($client)||!filter_var($client,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]])) $fail('Referensi klien tidak valid.');
     $client=(string)(int)$client; $before=$prior[$id]??[];
     if(($before['sumber']??null)!=='database'||($before['jenis']??null)!==$kind||(string)($before['klien_id']??'')!==$client){
      if($kind==='corporate') app(\App\Services\Akta\CorporateIdentityService::class)->legalSnapshot((int)$client);
      else app(\App\Services\Akta\ClientIdentityService::class)->snapshot((int)$client);
     }
    } else $client=null;
    $identity=$r['identitas']??null;
    if($identity!==null&&!is_array($identity)) $fail('Identitas perwakilan tidak valid.');
    $text=static function($v,int $max) use($fail): string {if($v===null)return '';if(!is_string($v)||mb_strlen($v)>$max)$fail('Isian perwakilan tidak valid.');return trim($v);};
    $name=$text($r['nama']??null,255);
    if($identity!==null){
     $allowed=$kind==='corporate'?['nama','jenis','provinsi','kabupaten','kecamatan','desa','jalan','rt','rw','kode_pos','dokumen_pendirian','akta_perubahan']:['nama','sapaan','gelar','warga','lahir','tanggal','pekerjaan','nik','paspor','provinsi','kabupaten','kecamatan','desa','jalan','rt','rw','kode_pos'];
     $identity=array_intersect_key($identity,array_flip($allowed)); $identity['nama']=$name;
     foreach($identity as $k=>$v){
      if(in_array($k,['provinsi','kabupaten','kecamatan','desa'],true)){if(!is_array($v))$fail('Wilayah tidak valid.');$identity[$k]=['id'=>$text($v['id']??null,30),'nama'=>$text($v['nama']??null,255)];}
      elseif(in_array($k,['dokumen_pendirian','akta_perubahan'],true)){
       if(!is_array($v)||!array_is_list($v)||count($v)>100)$fail('Riwayat legalitas tidak valid.');
       $docs=[];foreach($v as $doc){if(!is_array($doc))$fail('Dokumen tidak valid.');$out=[];foreach(array_intersect_key($doc,array_flip(['id','jenis_dokumen','nomor','tanggal','nama_notaris','wilayah_kerja','provinsi','kabupaten','nomor_akta','tanggal_akta','sk_nomor','sk_tanggal','sp_nomor','sp_tanggal'])) as $dk=>$dv){if(in_array($dk,['provinsi','kabupaten'],true)){if(!is_array($dv))$fail('Wilayah Notaris tidak valid.');$out[$dk]=['id'=>$text($dv['id']??null,30),'nama'=>$text($dv['nama']??null,255)];}else $out[$dk]=$text($dv,500);} $docs[]=$out;} $identity[$k]=$docs;
      }else $identity[$k]=$text($v,500);
     }
    }
    $clean[]=['id'=>$id,'jenis'=>$kind,'sumber'=>$source,'klien_id'=>$client,'nama'=>$name,'identitas'=>$identity,'jabatan'=>$text($r['jabatan']??null,255),'dasar_kewenangan'=>$text($r['dasar_kewenangan']??null,4000)];
    if($name!==''&&$identity!==null)$owners['rep:'.$pid.':'.$id]=true;
   }
   $p['kapasitas']=$caps;$p['pihak_diwakili']=$clean;
  }unset($p);
  foreach($data['pemegang_saham'] as $h){if(!is_array($h))$fail('Baris saham tidak valid.');$id=$h['penghadap_id']??'';if(!is_string($id)||($id!==''&&!isset($owners[$id])))$fail('Referensi pemegang saham tidak ditemukan.');}
  foreach(['direksi','komisaris'] as $kind){
   $list=$data['pengurus'][$kind]??[];if(!is_array($list)||!array_is_list($list)||count($list)>1000)$fail('Susunan pengurus tidak valid.');
   foreach($list as $row){if(!is_array($row))$fail('Pengurus tidak valid.');if(!isset($row['sumber_identitas']))continue;
    $source=$row['sumber_identitas'];$id=$row['penghadap_id']??'';
    if(!in_array($source,['penghadap','diwakili','database','manual'],true)||!is_string($id))$fail('Sumber pengurus tidak valid.');
    if($source==='penghadap'&&$id!==''&&!in_array($id,array_map(fn($p)=>(string)$p['id'],$data['penghadap']),true))$fail('Penghadap pengurus tidak ditemukan.');
    if($source==='diwakili'&&$id!==''){$found=false;foreach($data['penghadap'] as $p)foreach($p['pihak_diwakili'] as $rep)if($rep['jenis']==='individual'&&$rep['identitas']!==null&&$id==='rep:'.$p['id'].':'.$rep['id'])$found=true;if(!$found)$fail('Pengurus yang diwakili harus orang perseorangan.');}
    if(in_array($source,['manual','database'],true)&&$id!=='other')$fail('Referensi pengurus tidak valid.');
    if($source==='database'&&!empty($row['klien_id'])){if(!filter_var($row['klien_id'],FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]))$fail('Klien pengurus tidak valid.');$prior=false;foreach($original['pengurus'][$kind]??[] as $before)if(($before['sumber_identitas']??'')==='database'&&(string)($before['klien_id']??'')===(string)$row['klien_id'])$prior=true;if(!$prior)app(\App\Services\Akta\ClientIdentityService::class)->snapshot((int)$row['klien_id']);}
   }
  }
  foreach(['direksi','komisaris'] as $kind){
   $list=$data['pengurus'][$kind]??[];if(!is_array($list)||!array_is_list($list)||count($list)>1000)$fail('Susunan pengurus tidak valid.');
   foreach($list as $row){if(!is_array($row))$fail('Pengurus tidak valid.');if(!isset($row['sumber_identitas']))continue;
    $source=$row['sumber_identitas'];$id=$row['penghadap_id']??'';
    if(!in_array($source,['penghadap','diwakili','database','manual'],true)||!is_string($id))$fail('Sumber pengurus tidak valid.');
    if($source==='penghadap'&&$id!==''&&!in_array($id,array_map(fn($p)=>(string)$p['id'],$data['penghadap']),true))$fail('Penghadap pengurus tidak ditemukan.');
    if($source==='diwakili'&&$id!==''){$found=false;foreach($data['penghadap'] as $p)foreach($p['pihak_diwakili'] as $rep)if($rep['jenis']==='individual'&&$rep['identitas']!==null&&$id==='rep:'.$p['id'].':'.$rep['id'])$found=true;if(!$found)$fail('Pengurus yang diwakili harus orang perseorangan.');}
    if(in_array($source,['manual','database'],true)&&$id!=='other')$fail('Referensi pengurus tidak valid.');
    if($source==='database'&&!empty($row['klien_id'])){if(!filter_var($row['klien_id'],FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]))$fail('Klien pengurus tidak valid.');$prior=false;foreach($original['pengurus'][$kind]??[] as $before)if(($before['sumber_identitas']??'')==='database'&&(string)($before['klien_id']??'')===(string)$row['klien_id'])$prior=true;if(!$prior)app(\App\Services\Akta\ClientIdentityService::class)->snapshot((int)$row['klien_id']);}
   }
  }
  return $data;
 }
 private function storeUniversal(Request $request) {
  abort_if(strlen($request->getContent())>2000000,413);
  $v=$request->validate(['uuid'=>'required|uuid','layanan_id'=>'required|integer|min:1','schema_version'=>'required|integer|min:1','data_formulir'=>'required|array']);
  abort_unless($request->isJson(),415);
  try { $raw=json_decode($request->getContent(),true,512,JSON_THROW_ON_ERROR); }
  catch (\JsonException $e) { throw ValidationException::withMessages(['data_formulir'=>'JSON tidak valid.']); }
  if (!is_array($raw) || !isset($raw['data_formulir']) || !is_array($raw['data_formulir'])) {
   throw ValidationException::withMessages(['data_formulir'=>'Struktur draft tidak valid.']);
  }
  $id=(int)$v['layanan_id']; abort_if($id===92,422);
  $tenant=$this->tenant(); $user=$request->user()->id;
  try {
   $payload=app(\App\Services\Akta\UniversalDraftReferenceGuard::class)->check($id,['layanan_id'=>$id,'schema_version'=>(int)$v['schema_version'],'data_formulir'=>$raw['data_formulir']]);
   $descriptor=app(\App\Services\Akta\UniversalAktaFormEngine::class)->describe($id);
  
    } catch (\InvalidArgumentException|\OutOfBoundsException $e) {
   $stage = basename($e->getFile());
   $allowed = ['UniversalDraftValidationService.php','UniversalDraftReferenceGuard.php','UniversalAktaFormEngine.php'];
   $stage = in_array($stage,$allowed,true) ? $stage : 'Referensi';
   throw ValidationException::withMessages(['data_formulir'=>'Draft ditolak pada '.$stage.'. Periksa struktur atau referensi formulir.']);
  }


  $data=$payload['data_formulir']; $uuid=$v['uuid'];
  DB::transaction(function() use($tenant,$user,$id,$uuid,$data,$payload,$descriptor){
   $now=now();
   DB::table('akta_drafts')->insertOrIgnore(['uuid'=>$uuid,'tenant_id'=>$tenant,'layanan_id'=>$id,'jenis_dokumen'=>'minuta','mode'=>'master','status'=>'draft','judul'=>'Minuta '. $descriptor['nama'],'data_formulir'=>json_encode($data,JSON_THROW_ON_ERROR|JSON_UNESCAPED_UNICODE),'schema_version'=>$payload['schema_version'],'version'=>1,'created_by'=>$user,'updated_by'=>$user,'created_at'=>$now,'updated_at'=>$now]);
   $draft=AktaDraft::where('uuid',$uuid)->where('tenant_id',$tenant)->where('created_by',$user)->where('layanan_id',$id)->where('jenis_dokumen','minuta')->where('mode','master')->where('status','draft')->firstOrFail();
   abort_unless((int)$draft->schema_version===$payload['schema_version'] && $draft->data_formulir==$data,409,'Permintaan sudah tersimpan dengan data berbeda.');
  });
  return response()->json(['preview_url'=>route('layanan.akta-drafts.show',$uuid)])->header('Cache-Control','private, no-store');
 }
 public function store(Request $request) {
  if ($request->has('layanan_id')) return $this->storeUniversal($request);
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
