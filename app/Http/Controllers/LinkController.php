<?php
namespace App\Http\Controllers;
use App\Models\LinkKategori;
use App\Models\LinkWebsite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\LinkCollectionService;
use Illuminate\Validation\Rule;
class LinkController extends Controller {
 private function visible($query, Request $r){return $query->where(fn($q)=>$q->whereNull('user_id')->orWhere('user_id',$r->user()->id));}
 private function own($query,Request $r,$id){return $query->where('user_id',$r->user()->id)->findOrFail($id);}
 private function categories(Request $r){return $this->visible(LinkKategori::query(),$r)->orderBy('urutan')->orderBy('nama');}
 public function index(Request $r){$kategori=$this->categories($r)->where('aktif',true)->get();$links=app(LinkCollectionService::class)->items($r->user()->id);return view('link.index',compact('kategori','links'));}
 public function manage(Request $r){$kategori=$this->categories($r)->get();return view('link.kategori',compact('kategori'));}
 public function categorySave(Request $r,$id=null){$item=$id?$this->own(LinkKategori::query(),$r,$id):new LinkKategori; $data=$r->validate(['nama'=>['required','string','max:150',Rule::unique('link_kategori','nama')->where(fn($q)=>$q->where('user_id',$r->user()->id))->ignore($item->id)],'deskripsi'=>'nullable|string|max:1000','urutan'=>'required|integer|min:0|max:9999','aktif'=>'required|boolean']);$item->fill($data);$item->user_id=$r->user()->id;$item->save();return redirect()->route('link.kategori')->with('success','Kategori disimpan.');}
 private function item(Request $r,$id){return app(LinkCollectionService::class)->items($r->user()->id)->firstWhere('id',(int)$id) ?? abort(404);}
 public function form(Request $r,$id=null){$item=$id?$this->item($r,$id):new LinkWebsite;$kategori=$this->categories($r)->where('aktif',true)->get();return view('link.form',compact('item','kategori'));}
 public function save(Request $r,$id=null){$item=$id?$this->item($r,$id):new LinkWebsite;$data=$r->validate(['nama'=>'required|string|max:150','url'=>['required','string','max:2048','url:http,https'],'kategori_id'=>'required|integer','deskripsi'=>'nullable|string|max:1000']);$this->categories($r)->where('aktif',true)->findOrFail($data['kategori_id']);if($item->exists && $item->user_id===null){app(LinkCollectionService::class)->pref($r->user()->id,$item->id,['override_data'=>json_encode($data,JSON_THROW_ON_ERROR)]);}else{$item->fill($data);$item->user_id=$r->user()->id;$item->save();}return redirect()->route('link')->with('success','Link disimpan.');}
 public function destroy(Request $r,$id){$item=$this->item($r,$id);if($item->user_id===null){app(LinkCollectionService::class)->pref($r->user()->id,$item->id,['hidden'=>true,'favorite'=>false]);}else{$this->own(LinkWebsite::query(),$r,$id)->delete();}return redirect()->route('link')->with('success','Link dihapus dari koleksi.');}
 public function favorite(Request $r,$id){$uid=$r->user()->id;$data=$r->validate(['favorite'=>'required|boolean']);DB::transaction(function()use($r,$uid,$id,$data){DB::table('users')->where('id',$uid)->lockForUpdate()->first();$item=$this->item($r,$id);$svc=app(LinkCollectionService::class);if($data['favorite']&&!$item->favorite&&DB::table('link_preferensi')->where('user_id',$uid)->where('favorite',true)->count()>=8){throw \Illuminate\Validation\ValidationException::withMessages(['favorite'=>'Maksimal 8 website favorit.']);}$svc->pref($uid,$id,['favorite'=>(bool)$data['favorite']]);});return redirect()->route('link')->with('success','Favorit diperbarui.');}
 public function restore(Request $r){DB::table('link_preferensi')->where('user_id',$r->user()->id)->whereIn('link_id',LinkWebsite::whereNull('user_id')->select('id'))->update(['hidden'=>false,'override_data'=>null,'updated_at'=>now()]);return redirect()->route('link')->with('success','Link bawaan dipulihkan.');}
}
