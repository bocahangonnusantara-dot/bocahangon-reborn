<?php
namespace App\Services;
use App\Models\LinkWebsite;
use App\Models\LinkKategori;
use Illuminate\Support\Facades\DB;
class LinkCollectionService {
 public function items(int $uid){
  $categories=LinkKategori::where(fn($q)=>$q->whereNull('user_id')->orWhere('user_id',$uid))->where('aktif',true)->pluck('id');
  $prefs=DB::table('link_preferensi')->where('user_id',$uid)->get()->keyBy('link_id');
  return LinkWebsite::where(fn($q)=>$q->whereNull('user_id')->orWhere('user_id',$uid))->where('aktif',true)->get()->map(function($item)use($prefs){$pref=$prefs->get($item->id);if($pref?->hidden)return null;if($item->user_id===null && $pref?->override_data){$item->fill(json_decode($pref->override_data,true,512,JSON_THROW_ON_ERROR));}$item->favorite=(bool)($pref?->favorite);return $item;})->filter(fn($item)=>$item && $categories->contains($item->kategori_id))->sortBy([['urutan','asc'],['nama','asc']])->values();
 }
 public function pref(int $uid,int $id,array $data):void {DB::table('link_preferensi')->upsert([array_merge(['user_id'=>$uid,'link_id'=>$id,'created_at'=>now(),'updated_at'=>now()],$data)],['user_id','link_id'],array_merge(array_keys($data),['updated_at']));}
}
