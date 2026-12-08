@extends('layouts.app')
@section('page-title', 'Preview Data Akta')
@section('content')
@php
$labels=['warga'=>'Kewarganegaraan','lahir'=>'Tempat lahir','tanggal_lahir'=>'Tanggal lahir','gelar'=>'Gelar','nik'=>'NIK','rt'=>'RT','rw'=>'RW','kbli'=>'KBLI','kode'=>'Kode KBLI','zona_waktu'=>'Zona waktu','desa'=>'Desa / Kelurahan','kabupaten'=>'Kabupaten / Kota','jalan'=>'Alamat','pihak_diwakili'=>'Pihak yang diwakili','kapasitas'=>'Kapasitas bertindak','nominal_per_saham'=>'Nominal per saham','nominal_saham'=>'Nominal per saham','renvoi'=>'Renvoi','mode'=>'Mode pekerjaan'];
$hidden=['id','uuid','order_id','schema_version','tenant_id','person_id','klien_id','karyawan_id','penghadap_id','sumber_identitas'];
$label=static fn($k)=>$labels[$k]??ucfirst(str_replace('_',' ',(string)$k));
$format=static function($v,$k) {
 if($v===null||$v==='')return 'Belum diisi';
 if(is_bool($v))return $v?'Ya':'Tidak';
 $s=(string)$v;
 if(preg_match('/^\d{4}-\d{2}-\d{2}$/D',$s)&&str_contains($k,'tanggal'))return substr($s,8,2).'-'.substr($s,5,2).'-'.substr($s,0,4);
 if(in_array($k,['modal_dasar','modal_disetor','nominal_per_saham','nominal_saham','nominal','nilai','nilai_transaksi','harga','njop'],true)&&preg_match('/^(?:\d+|\d{1,3}(?:\.\d{3})+)(?:,\d+)?$/D',$s)){ $a=explode(',',str_replace('.','',$s),2);return 'Rp '.preg_replace('/\B(?=(\d{3})+(?!\d))/','.',$a[0]).(isset($a[1])?','.$a[1]:''); }
 return ['master'=>'Master Akta','unlimited'=>'Tidak terbatas','self'=>'Diri sendiri','individual'=>'Perorangan','corporate'=>'Badan hukum','manual'=>'Manual','database'=>'Database klien'][$s]??$s;
};
$e=static fn($v)=>htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');
$visible=static fn($k)=>!in_array($k,$hidden,true)&&!str_ends_with((string)$k,'_id');
$render=function($v,$key='') use (&$render,$label,$format,$e,$visible){
 if(!is_array($v))return $e($format($v,$key));
 if(!$v)return '<span class="up-muted">Belum diisi</span>';
 if(array_key_exists('id',$v)&&array_key_exists('nama',$v)&&count($v)===2)return $e($format($v['nama'],$key));
 if(array_is_list($v)){
  $columns=[];$flat=true;
  foreach($v as $r){if(!is_array($r)||array_is_list($r)){$flat=false;break;}foreach($r as $k=>$x){if(!$visible($k))continue;if(is_array($x)){$flat=false;break 2;}$columns[$k]=true;}}
  if($flat&&$columns){$h='<div class="up-scroll"><table><thead><tr><th>No.</th>';foreach($columns as $k=>$_)$h.='<th>'.$e($label($k)).'</th>';$h.='</tr></thead><tbody>';foreach($v as $i=>$r){$h.='<tr><td>'.($i+1).'</td>';foreach($columns as $k=>$_)$h.='<td>'.$render($r[$k]??null,$k).'</td>';$h.='</tr>';}return $h.'</tbody></table></div>';}
  $h='';foreach($v as $i=>$r)$h.='<article class="up-item"><h3>'.$e($label($key)).' '.($i+1).'</h3>'.$render($r,$key).'</article>';return $h;
 }
 $h='';$nested='';foreach($v as $k=>$x){if(!$visible($k))continue;if(is_array($x)&&!(count($x)===2&&array_key_exists('id',$x)&&array_key_exists('nama',$x))){$nested.='<div class="up-group"><h3>'.$e($label($k)).'</h3>'.$render($x,$k).'</div>';continue;}$h.='<div><dt>'.$e($label($k)).'</dt><dd>'.$render($x,$k).'</dd></div>';}
 return ($h!==''?'<dl>'.$h.'</dl>':'').$nested ?: '<span class="up-muted">Belum diisi</span>';
};
@endphp
<link rel="stylesheet" href="{{ asset('css/enotarius-design-system.css') }}">
<style>
#up-preview{width:100%;min-width:0;font-size:14px;color:#1e293b}#up-preview .up-hero{background:linear-gradient(120deg,#1e293b,#344563);color:white;border-radius:12px;padding:24px;display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap}#up-preview h1{font-size:26px;font-weight:700;margin:8px 0}#up-preview .up-hero p{color:#e2e8f0;margin:6px 0}#up-preview .up-toolbar{display:flex;gap:8px;flex-wrap:wrap;margin:16px 0}#up-preview details{background:white;border:1px solid #dce3ec;border-radius:10px;margin:12px 0;padding:0 16px 16px}#up-preview details:not([open]){padding-bottom:0}#up-preview summary{cursor:pointer;display:flex;align-items:center;gap:12px;font-weight:700;padding:16px 0;list-style:none}#up-preview summary::-webkit-details-marker{display:none}#up-preview summary:after{content:'+';margin-left:auto}#up-preview details[open]>summary:after{content:'−'}#up-preview .up-no{background:#e8effc;color:#1e40af;border-radius:8px;padding:5px 9px}#up-preview dl{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,190px),1fr));gap:14px 20px;margin:12px 0}#up-preview dt{font-size:12px;color:#64748b}#up-preview dd{margin:4px 0;font-weight:500;white-space:pre-wrap;overflow-wrap:anywhere}#up-preview .up-item,#up-preview .up-group{padding:12px;margin:12px 0;background:#f8fafc;border-left:3px solid #93b4ef;border-radius:6px}#up-preview h3{font-weight:700;margin:4px 0 10px}#up-preview .up-scroll{overflow:auto}#up-preview table{width:100%;border-collapse:collapse}#up-preview th,#up-preview td{text-align:left;padding:10px;border-bottom:1px solid #e2e8f0;white-space:pre-wrap;overflow-wrap:anywhere}#up-preview th{background:#f1f5f9}#up-preview .up-muted{color:#64748b}#up-preview .up-note{margin:16px 0;color:#64748b}@media(max-width:640px){#up-preview dl{grid-template-columns:1fr}#up-preview h1{font-size:22px}}
</style>
<div id="up-preview">
 <header class="up-hero"><div><small>Layanan / Master Akta</small><h1>Preview Data Akta</h1><p>{{ data_get($draft->data_formulir,'kepala_akta.judul') ?: $draft->judul }}</p><p>Draft tersimpan &middot; Versi {{ $draft->version }}</p></div><a class="en-btn en-btn-outline" href="{{ route('layanan.master-akta-m1',['layananId'=>$draft->layanan_id,'dokumen'=>'minuta']) }}">Buka formulir baru</a></header>
 <div class="up-toolbar"><a class="en-btn en-btn-outline" href="{{ route('layanan.master-akta-m1',['layananId'=>$draft->layanan_id,'dokumen'=>'minuta','edit_draft'=>$draft->uuid]) }}">Edit Data</a><a class="en-btn en-btn-outline" href="{{ route('layanan.akta-drafts.index') }}">Kembali ke Daftar Draft</a><button type="button" class="en-btn en-btn-outline" data-up-open>Buka Semua</button><button type="button" class="en-btn en-btn-outline" data-up-close>Tutup Semua</button></div>
 <section class="en-card" style="padding:16px;margin:16px 0" id="m705-document-panel">
 <h3>Pengelolaan Dokumen Word</h3>
 @if(session('success'))<p role="status">{{ session('success') }}</p>@endif
 @foreach(['word','version','source_uuid','word_file','catatan_revisi'] as $field)
 @error($field)<p role="alert" style="color:#b91c1c">{{ $message }}</p>@enderror
 @endforeach
 <p class="up-note">Template redaksi belum diaktifkan. Generate Word dan Siap Cetak tersedia setelah template layanan disempurnakan.</p>
 <div class="up-toolbar"><button type="button" class="en-btn en-btn-outline" disabled>Word Tanpa Nomor</button><button type="button" class="en-btn en-btn-outline" disabled>Word Dengan Nomor</button><a class="en-btn en-btn-outline" href="{{ route('layanan.akta-drafts.show',$draft->uuid) }}">Muat Ulang Riwayat</a></div>
 @php
 $revisionSources=$documents->filter(fn($d)=>(int)$d->versi_data===(int)$draft->version && in_array($d->mode_dokumen,['tanpa_nomor','dengan_nomor'],true));
 $revisionById=$documents->keyBy('id');
 @endphp
 <h3>Upload Word Hasil Revisi</h3>
 @if($revisionSources->isEmpty())
 <p class="up-note">Belum ada dokumen sumber dari versi data terkini.</p>
 @else
 <form method="POST" enctype="multipart/form-data" action="{{ route('layanan.akta-drafts.documents.revision',$draft->uuid) }}" style="display:grid;gap:10px;max-width:720px">
 @csrf
 <input type="hidden" name="version" value="{{ $draft->version }}">
 <label for="up-revision-source">Dokumen sumber</label>
 <select id="up-revision-source" name="source_uuid" required><option value="">Pilih dokumen sumber</option>
 @foreach($revisionSources as $source)
 <option value="{{ $source->uuid }}" @selected(old('source_uuid')===$source->uuid)>V{{ $source->versi_dokumen }} - {{ $source->mode_dokumen==='tanpa_nomor'?'Tanpa Nomor':'Dengan Nomor' }}</option>
 @endforeach
 </select>
 <label for="up-revision-file">File DOCX (maksimal 20 MB)</label><input id="up-revision-file" type="file" name="word_file" accept=".docx" required>
 <label for="up-revision-note">Catatan revisi (opsional)</label><textarea id="up-revision-note" name="catatan_revisi" maxlength="2000" rows="3">{{ old('catatan_revisi') }}</textarea>
 <div><button type="submit" class="en-btn en-btn-primary">Simpan Word Hasil Revisi</button></div>
 </form>
 @endif
 <h3>Riwayat Dokumen Word</h3>
 @if($documents->isEmpty())<p class="up-note">Belum ada dokumen Word tersimpan.</p>@else
 <p class="up-note">Edit data draft yang memiliki dokumen masih dibatasi. Dokumen lama tetap tersimpan.</p>
 <div class="up-scroll"><table><thead><tr><th>Versi dokumen</th><th>Versi data</th><th>Mode</th><th>Sumber</th><th>Catatan</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
 @foreach($documents as $document)
 <tr><td>{{ $document->versi_dokumen }}</td><td>{{ $document->versi_data }} @if((int)$document->versi_data!==(int)$draft->version)(Lama)@endif</td><td>{{ $document->mode_dokumen==='tanpa_nomor'?'Tanpa Nomor':'Dengan Nomor' }}</td><td>{{ $document->sumber_dokumen==='upload'?'Revisi':'Generate' }} @if($document->dokumen_sumber_id) (V{{ $revisionById->get($document->dokumen_sumber_id)?->versi_dokumen ?? '?' }}) @endif</td><td>{{ $document->catatan_revisi }}</td><td>{{ $document->status }}</td><td><a class="en-btn en-btn-outline" href="{{ route('layanan.akta-drafts.documents.word',['uuid'=>$draft->uuid,'documentUuid'=>$document->uuid]) }}">Unduh Word</a></td></tr>
 @endforeach
 </tbody></table></div>
 @endif
 </section>
 @foreach($descriptor['sections'] as $section)
 <details open><summary><span class="up-no">{{ sprintf('%02d',$section['number']) }}</span>{{ $section['label'] }}</summary>{!! $render($sections[$section['key']]??[], $section['key']) !!}</details>
 @endforeach
 <p class="up-note">Preview data tersimpan, bukan minuta final. Redaksi mengikuti template masing-masing layanan.</p>
</div>
<script>
(()=>{const root=document.getElementById('up-preview');if(!root)return;for(const [selector,open] of [['[data-up-open]',true],['[data-up-close]',false]])root.querySelector(selector).addEventListener('click',()=>root.querySelectorAll('details').forEach(d=>d.open=open));})();
</script>
<script>
(function(){
 const root=document.getElementById('up-preview');
 if(!root || root.dataset.m702Exclusive==='1')return;
 root.dataset.m702Exclusive='1';
 const sections=()=>Array.from(root.querySelectorAll('details')).filter(d=>!d.parentElement.closest('details') || !root.contains(d.parentElement.closest('details')));
 root.addEventListener('click',function(e){
  const summary=e.target.closest('summary');
  if(!summary || !root.contains(summary) || e.target.closest('button,a,input,select,textarea,label'))return;
  const section=summary.parentElement;
  const list=sections();
  if(!list.includes(section))return;
  e.preventDefault();
  const opening=!section.open;
  list.forEach(d=>{d.open=opening && d===section;});
 });
})();
</script>
@endsection
