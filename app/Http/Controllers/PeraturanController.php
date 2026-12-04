<?php
namespace App\Http\Controllers;
use App\Models\Peraturan;
use App\Models\PeraturanKategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\UniqueConstraintViolationException;
class PeraturanController extends Controller {
 const JENIS=['Undang-Undang','Perppu','Peraturan Pemerintah','Peraturan Presiden','Peraturan Menteri','Peraturan Daerah','Keputusan','Surat Edaran','Lainnya'];
 public function index(Request $request){
  $kategori=PeraturanKategori::where('aktif',true)->withCount('peraturan')->orderBy('urutan')->orderBy('id')->get();
  $filters=$request->validate(['q'=>'nullable|string|max:200','kategori'=>'nullable|integer|exists:peraturan_kategori,id']);
  $q=trim($filters['q']??''); $kid=$filters['kategori']??null;
  $query=Peraturan::with('kategori');
  if($kid) $query->whereHas('kategori',fn($b)=>$b->where('peraturan_kategori.id',$kid)->where('aktif',true));
  foreach(preg_split('/\s+/u',$q,-1,PREG_SPLIT_NO_EMPTY) as $word){
   $query->where(function($b)use($word){foreach(['jenis_peraturan','nomor','tahun','judul','instansi_penerbit','kata_kunci'] as $field) $b->orWhere($field,'like','%'.$word.'%'); $b->orWhereHas('kategori',fn($c)=>$c->where('nama','like','%'.$word.'%'));});
  }
  $terbaru=$query->latest('id')->paginate(20)->withQueryString();
  return view('peraturan.index',compact('kategori','terbaru','q','kid'));
 }
 public function create(){return $this->form(new Peraturan(['tahun'=>now()->year]));}
 public function edit(Peraturan $peraturan){return $this->form($peraturan);}
 private function form(Peraturan $item){
  $selected=$item->exists?$item->kategori()->pluck('peraturan_kategori.id')->all():[];
  $kategori=PeraturanKategori::where(fn($q)=>$q->where('aktif',true)->orWhereIn('id',$selected))->orderBy('urutan')->orderBy('id')->get();
  return view('peraturan.form', ['item'=>$item,'kategori'=>$kategori,'selected'=>$selected,'jenis'=>self::JENIS]);
 }
 public function store(Request $request){return $this->save($request,new Peraturan);}
 public function update(Request $request,Peraturan $peraturan){return $this->save($request,$peraturan);}
 private function save(Request $request,Peraturan $item){
  $data=$request->validate([
   'jenis_peraturan'=>['required',Rule::in(self::JENIS)],'nomor'=>'required|string|max:100','tahun'=>'required|integer|min:1|max:9999','judul'=>'required|string|max:500','instansi_penerbit'=>'required|string|max:150',
   'pdf'=>[$item->pdf_path?'nullable':'required','file','mimes:pdf','extensions:pdf','max:20480'],
   'url_sumber'=>'nullable|url:http,https|max:2048','kata_kunci'=>'nullable|string|max:2000','kategori'=>'required|array|min:1|max:200','kategori.*'=>'required|integer|distinct|exists:peraturan_kategori,id'
  ]);
  $ids=array_map('intval',$data['kategori']); unset($data['kategori'],$data['pdf']);
  $path=null;
  if($request->hasFile('pdf')){ $path=$request->file('pdf')->store('peraturan-pdf','local'); if(!$path) throw ValidationException::withMessages(['pdf'=>'PDF gagal disimpan.']); }
  try { DB::transaction(function() use($item,$data,$ids,$path){
   if($item->exists) $item=Peraturan::whereKey($item->id)->lockForUpdate()->firstOrFail();
   $previous=$item->exists?$item->kategori()->pluck('peraturan_kategori.id')->all():[];
   $rows=PeraturanKategori::whereIn('id',$ids)->orderBy('id')->lockForUpdate()->get();
   if($rows->count()!==count($ids)||$rows->contains(fn($k)=>!$k->aktif&&!in_array($k->id,$previous))) throw ValidationException::withMessages(['kategori'=>'Kategori tidak tersedia atau sudah nonaktif.']);
   if($path) $item->pdf_path=$path;
   if(!$item->pdf_path) throw ValidationException::withMessages(['pdf'=>'PDF wajib diunggah.']);
   $item->fill($data)->save(); $item->kategori()->sync($ids);
  }); } catch(UniqueConstraintViolationException $e){if($path) \Illuminate\Support\Facades\Storage::disk('local')->delete($path); throw ValidationException::withMessages(['nomor'=>'Identitas peraturan sudah terdaftar.']);} catch(\Throwable $e){if($path) \Illuminate\Support\Facades\Storage::disk('local')->delete($path); throw $e;}
  return redirect()->route('peraturan')->with('success','Peraturan berhasil disimpan.');
 }
 public function pdf(Peraturan $peraturan){return $this->serve($peraturan,false);}
 public function download(Peraturan $peraturan){return $this->serve($peraturan,true);}
 private function serve(Peraturan $p,bool $download){
  $disk=\Illuminate\Support\Facades\Storage::disk('local');
  abort_unless($p->pdf_path && preg_match('~^peraturan-pdf/[A-Za-z0-9]+\.pdf$~D',$p->pdf_path) && $disk->exists($p->pdf_path),404);
  $name='peraturan-'.$p->id.'.pdf';
  $headers=['Content-Type'=>'application/pdf','X-Content-Type-Options'=>'nosniff','Cache-Control'=>'private, no-store'];
  return $download?response()->download($disk->path($p->pdf_path),$name,$headers):response()->file($disk->path($p->pdf_path),$headers);
 }
 public function destroy(Peraturan $peraturan){$peraturan->delete();return redirect()->route('peraturan')->with('success','Peraturan berhasil dihapus dari koleksi.');}
}
