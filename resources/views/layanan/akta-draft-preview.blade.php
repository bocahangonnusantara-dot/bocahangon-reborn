@extends('layouts.app')
@section('page-title', 'Preview Data Akta')
@section('content')
@php
$d=$draft->data_formulir;
$get=fn($key,$default='')=>data_get($d,$key,$default);
$val=static function($v){if(is_array($v))$v=$v['nama']??'';return is_scalar($v)&&trim((string)$v)!==''?(string)$v:'Belum diisi';};
$rp=fn($v)=>$val($v);
// Preview-only totals; never modify stored draft values.
$readCount=static function($v){
    if(!is_scalar($v))return null;
    $s=(string)$v;
    if(!preg_match('/^(?:[0-9]+|[0-9]{1,3}(?:\.[0-9]{3})+)$/D',$s))return null;
    $s=ltrim(str_replace('.','',$s),'0');
    if(strlen($s)>18)return null;
    return (int)$s;
};
$sumCount=static function($rows,$key) use($readCount){
    if(!$rows)return null;
    $sum=0;
    foreach($rows as $row){$n=$readCount($row[$key]??null);if($n===null||$n>PHP_INT_MAX-$sum)return null;$sum+=$n;}
    return $sum;
};
$formatCount=static fn($n)=>$n===null?'Belum diisi':preg_replace('/\B(?=(\d{3})+(?!\d))/', '.', (string)$n);
$holders=$get('pemegang_saham',[]);
$totalShares=$sumCount($holders,'jumlah_saham');
$totalValue=$sumCount($holders,'nilai');
$paidShares=$readCount($get('permodalan.jumlah_saham_disetor'));
$totalPercent='Belum diisi';
if($totalShares!==null && $paidShares!==null && $paidShares>0){
    // Exact integer long division, matching the form's truncation to two decimals.
    $whole=intdiv($totalShares,$paidShares);$rem=$totalShares%$paidShares;$digits='';
    for($j=0;$j<4;$j++){
        $acc=0;$digit=0;
        for($k=0;$k<10;$k++){
            if($acc >= $paidShares-$rem){$acc-=$paidShares-$rem;$digit++;}else{$acc+=$rem;}
        }
        $digits.=(string)$digit;$rem=$acc;
    }
    $percentWhole=ltrim((string)$whole.substr($digits,0,2),'0');
    $fraction=rtrim(substr($digits,2),'0');
    $totalPercent=($percentWhole===''?'0':$percentWhole).($fraction===''?'':','.$fraction).'%';
}
$people=collect($get('penghadap',[]))->keyBy('id');
$name=function($id) use($people,$val){$parts=explode(':',(string)$id);if(count($parts)===3&&$parts[0]==='rep'){ $person=$people->get($parts[1]);foreach($person['pihak_diwakili']??[] as $r){if((string)$r['id']===$parts[2])return $val($r['nama']??'').' (diwakili '.$val($person['nama']??'').')';}}return $val(data_get($people->get($id),'nama'));};
$sections=['Informasi Order','Kepala Akta','Identitas Notaris','Identitas Para Penghadap','Nama dan Kedudukan Perseroan','Maksud dan Tujuan serta Kegiatan Usaha','Permodalan Perseroan','Susunan Pemegang Saham','Susunan Direksi dan Dewan Komisaris','Identitas Saksi','Penutup Akta'];
$identity=['sapaan'=>'Sapaan','nama'=>'Nama lengkap','gelar'=>'Gelar','warga'=>'Kewarganegaraan','kewarganegaraan'=>'Kewarganegaraan','lahir'=>'Tempat lahir','tempat_lahir'=>'Tempat lahir','tanggal'=>'Tanggal lahir','tanggal_lahir'=>'Tanggal lahir','pekerjaan'=>'Pekerjaan','nik'=>'NIK','paspor'=>'Paspor','provinsi'=>'Provinsi','kabupaten'=>'Kabupaten / Kota','kecamatan'=>'Kecamatan','desa'=>'Desa / Kelurahan','jalan'=>'Alamat','rt'=>'RT','rw'=>'RW','sementara'=>'Sementara berada di wilayah Notaris'];
$maps=[1=>['judul'=>'Judul','nomor'=>'Nomor (uji)','tanggal'=>'Tanggal','hari'=>'Hari','pukul'=>'Pukul','zona'=>'Zona waktu'],2=>['nama'=>'Nama Notaris','kedudukan'=>'Tempat kedudukan'],4=>['nama'=>'Nama perseroan','provinsi'=>'Provinsi','kedudukan'=>'Kabupaten / Kota','jangka_waktu'=>'Jangka waktu','tahun'=>'Jumlah tahun'],6=>['modal_dasar'=>'Modal dasar (Rp)','nominal_saham'=>'Nominal per saham (Rp)','jumlah_saham_dasar'=>'Jumlah saham modal dasar','persen_disetor'=>'Persentase modal disetor','modal_disetor'=>'Modal disetor (Rp)','jumlah_saham_disetor'=>'Jumlah saham disetor'],10=>['tempat'=>'Tempat penandatanganan','pembacaan'=>'Pembacaan akta','catatan_tanda_tangan'=>'Catatan penandatanganan','renvoi'=>'Renvoi']];
$keys=[1=>'kepala_akta',2=>'notaris',4=>'perseroan',6=>'permodalan',10=>'penutup_akta'];
@endphp
<link rel="stylesheet" href="{{ asset('css/enotarius-design-system.css') }}">
<style>
#ap3{width:100%;min-width:0;font-size:14px}#ap3 .hero{background:linear-gradient(120deg,#1e293b,#344563);padding:24px;border-radius:12px;color:white;display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap}#ap3 h1{font-size:26px;font-weight:700;margin:8px 0}#ap3 .hero p{margin:5px 0;color:#e2e8f0}#ap3 .stats{margin:16px 0;grid-template-columns:repeat(auto-fit,minmax(min(100%,190px),1fr))}#ap3 .tile{border-top:3px solid var(--en-primary)}#ap3 .tile strong{display:block;font-size:20px;overflow-wrap:anywhere}#ap3 .toolbar{margin:20px 0 12px}#ap3>details{padding:0 16px 16px}#ap3>details:not([open]){padding-bottom:0}#ap3>details>summary{margin:0 -16px;padding:16px;cursor:pointer;list-style:none;display:flex;align-items:center;gap:12px}#ap3>details>summary::-webkit-details-marker{display:none}#ap3>details>summary:after{content:'+';margin-left:auto;color:var(--en-muted);font-size:20px}#ap3>details[open]>summary:after{content:'−'}#ap3>details[open]>summary{margin-bottom:16px}#ap3 .section-no{background:#e8effc;color:#1e40af;border-radius:8px;padding:5px 9px;font-weight:700}#ap3 dl{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,190px),1fr));gap:12px 20px;margin:12px 0}#ap3 dt{color:var(--en-muted);font-size:12px}#ap3 dd{margin:4px 0;white-space:pre-wrap;overflow-wrap:anywhere;font-weight:500}#ap3 article{margin:12px 0}#ap3 article article{background:#f8fafc;box-shadow:none;border-left:3px solid #93b4ef}#ap3 h3{font-weight:700;font-size:15px;margin:12px 0}#ap3 .scroll{overflow:auto}#ap3 table{min-width:480px}#ap3 td{white-space:pre-wrap;overflow-wrap:anywhere}#ap3 .r1d-share-preview tr>:nth-child(n+2){text-align:right;font-variant-numeric:tabular-nums}#ap3 .r1d-share-preview tfoot{font-weight:700}#ap3 .board-head{display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;align-items:center}#ap3 .board-role{background:#e8effc;color:#1e40af;padding:5px 10px;border-radius:20px;font-weight:600}#ap3 .note{color:var(--en-muted);margin:16px 0}#ap3 .hero .en-btn-outline{color:#1e293b}#ap3 .board-card dl{margin-bottom:0}@media(max-width:640px){#ap3 .hero{padding:16px}#ap3 dl{grid-template-columns:1fr}#ap3 h1{font-size:22px}}
</style>

<style id="ap3-preview-r2-e-r2">
#ap3 .ap3-preview-header{display:grid;grid-template-columns:minmax(0,1fr) auto;align-items:center;gap:24px;padding:28px;background:linear-gradient(120deg,#1e293b,#344563);border-radius:12px;color:#fff}
#ap3 .ap3-preview-info{display:flex;flex-direction:column;align-items:flex-start;gap:7px;min-width:0}
#ap3 .ap3-preview-info h1{margin:4px 0;font-size:28px;line-height:1.25;color:#fff}
#ap3 .ap3-preview-info p{margin:0;overflow-wrap:anywhere;color:#e2e8f0}
#ap3 .ap3-preview-info .ap3-company{font-size:19px;font-weight:700;color:#fff}
#ap3 .ap3-preview-info .ap3-version,#ap3 .ap3-crumb,#ap3 .ap3-back{font-size:13px;color:#cbd5e1}
#ap3 .ap3-back{text-decoration:none;margin-bottom:5px}#ap3 .ap3-back:hover{text-decoration:underline}
#ap3 .ap3-preview-actions .en-btn{padding:12px 20px;white-space:nowrap}
#ap3 .ap3-mode{margin:16px 0;padding:12px 16px;background:#f1f5f9;border-radius:8px;color:#475569}
#ap3 .ap3-summary-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px}
#ap3 .ap3-summary-grid .tile{min-width:0;padding:18px}
#ap3 .ap3-summary-grid .tile strong{margin-top:8px}
#ap3>details>summary{font-weight:700;color:#1e293b}
#ap3 .ap3-kbli-table{table-layout:fixed;min-width:620px;width:100%}
#ap3 .ap3-kbli-table th:first-child{width:100px}#ap3 .ap3-kbli-table th:nth-child(2){width:28%}
#ap3 .ap3-kbli-table td{overflow-wrap:break-word;word-break:normal}
@media(max-width:900px){#ap3 .ap3-summary-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:600px){#ap3 .ap3-preview-header{grid-template-columns:minmax(0,1fr);padding:20px;gap:16px}#ap3 .ap3-summary-grid{grid-template-columns:minmax(0,1fr)}#ap3 .ap3-preview-info h1{font-size:23px}}
</style>
<div id="ap3" class="en-ds">
<header class="ap3-preview-header">
<div class="ap3-preview-info">
<a class="ap3-back" href="{{ route('layanan.akta-drafts.index') }}">&larr; Kembali ke Daftar Minuta</a>
<small class="ap3-crumb">Layanan / Akta Notaris / PT PMDN</small>
<h1>Preview Data Akta</h1>
<p class="ap3-kind">{{ $draft->judul }}</p>
<p class="ap3-company">{{ $val($get('perseroan.nama')) }}</p>
<p class="ap3-version">Draft Pengujian &middot; Versi {{ $draft->version }}</p>
</div>
<div class="ap3-preview-actions"><a class="en-btn en-btn-primary" href="{{ route('layanan.master-akta-m1',['layananId'=>92,'dokumen'=>'minuta','edit_draft'=>$draft->uuid]) }}">Edit Data</a></div>
</header>
<section class="en-card" style="margin:16px 0;padding:16px">
<h3>Generate Word</h3>
@error('word')<p role="alert" style="color:#b91c1c">{{ $message }}</p>@enderror
<form method="POST" action="{{ route('layanan.akta-drafts.word',$draft->uuid) }}" style="display:flex;gap:12px;align-items:center;flex-wrap:wrap">
@csrf
<input type="hidden" name="version" value="{{ $draft->version }}">
<label for="minuta-word-mode">Mode dokumen</label>
<select id="minuta-word-mode" name="mode" required><option value="tanpa_nomor">Tanpa Nomor Akta</option><option value="dengan_nomor">Dengan Nomor Akta</option></select>
<button type="submit" class="en-btn en-btn-primary">Generate Word</button>
</form>
<p class="note">DOCX A4 Portrait untuk pencetakan A3 Booklet. Draft pengujian; redaksi masih memerlukan pemeriksaan Notaris. File otomatis tersimpan dalam sistem. Setelah unduhan selesai, klik Muat Ulang Riwayat.</p>
</section>
<section class="en-card" style="margin:16px 0;padding:16px">
<h3>Upload Word Hasil Revisi</h3>
@if(session('success'))<p role="status" style="color:#15803d">{{ session('success') }}</p>@endif
@foreach(['version','source_uuid','word_file','catatan_revisi'] as $field)
@error($field)<p role="alert" style="color:#b91c1c">{{ $message }}</p>@enderror
@endforeach
@php
$revisionSources=$documents->filter(fn($d)=>(int)$d->versi_data===(int)$draft->version && in_array($d->mode_dokumen,['tanpa_nomor','dengan_nomor'],true));
$revisionById=$documents->keyBy('id');
@endphp
@if($revisionSources->isEmpty())
<p class="note">Generate Word dari versi data terkini sebelum mengunggah revisi.</p>
@else
<form method="POST" enctype="multipart/form-data" action="{{ route('layanan.akta-drafts.documents.revision',$draft->uuid) }}" style="display:grid;gap:12px;max-width:720px">
@csrf
<input type="hidden" name="version" value="{{ $draft->version }}">
<label for="revision-source">Dokumen sumber</label>
<select id="revision-source" name="source_uuid" required style="padding:10px;border:1px solid #cbd5e1;border-radius:8px">
<option value="">Pilih versi dokumen sumber</option>
@foreach($revisionSources as $source)
<option value="{{ $source->uuid }}" @selected(old('source_uuid')===$source->uuid)>V{{ $source->versi_dokumen }} — {{ $source->mode_dokumen==='tanpa_nomor'?'Tanpa Nomor':'Dengan Nomor' }} — {{ $source->sumber_dokumen==='upload'?'Hasil revisi':'Generate' }}</option>
@endforeach
</select>
<label for="revision-file">File Word hasil revisi</label>
<input id="revision-file" type="file" name="word_file" accept=".docx,application/vnd.openxmlformats-officedocument.wordprocessingml.document" required>
<label for="revision-note">Catatan revisi (opsional)</label>
<textarea id="revision-note" name="catatan_revisi" maxlength="2000" rows="3" style="padding:10px;border:1px solid #cbd5e1;border-radius:8px">{{ old('catatan_revisi') }}</textarea>
<p class="note">DOCX maksimal 20 MB, mengikuti batas PHP. Pilih sumber yang benar; mode nomor mengikuti sumber. Isi Word tidak mengubah data formulir. Dokumen lama tetap tersimpan.</p>
<div><button type="submit" class="en-btn en-btn-primary">Simpan Word Hasil Revisi</button></div>
</form>
@endif
</section>
<section class="en-card" style="margin:16px 0;padding:16px">
<h3>Pencetakan Minuta Akta</h3>
@php
 $bookletCandidates=$documents->where('status','siap_cetak');
 $bookletDocument=$bookletCandidates->count()===1 ? $bookletCandidates->first() : null;
@endphp
@if($bookletDocument && (int)$bookletDocument->versi_data===(int)$draft->version)
<p style="color:#15803d"><strong>Siap Cetak — V{{ $bookletDocument->versi_dokumen }}</strong></p>
<p>Versi data {{ $bookletDocument->versi_data }} — {{ $bookletDocument->mode_dokumen==='dengan_nomor'?'Dengan Nomor Akta':'Tanpa Nomor Akta' }}</p>
<a class="en-btn en-btn-primary" href="{{ route('layanan.akta-drafts.documents.word',['uuid'=>$draft->uuid,'documentUuid'=>$bookletDocument->uuid,'print_ready'=>1]) }}">Unduh Dokumen Siap Cetak</a>
@else
<p class="note">Belum ada dokumen siap cetak yang valid. Tetapkan versi data terkini pada riwayat dokumen.</p>
@endif
<details style="margin-top:16px"><summary>Panduan Pencetakan A3 Booklet</summary>
<p>Dokumen sumber A4 Portrait. Gunakan kertas A3 Landscape, booklet, dan duplex. Pertahankan ukuran halaman dan margin sumber.</p>
<ol style="padding-left:24px;list-style:decimal">
<li>Unduh dokumen siap cetak dan buka di Microsoft Word.</li>
<li>Gunakan pengaturan booklet pada driver printer yang mendukung A3; jangan aktifkan booklet dua kali. Jika menggunakan Word Book fold, gunakan salinan kerja dan periksa ulang tata letak.</li>
<li>Pilih A3, landscape, duplex; uji arah balik (umumnya sisi pendek untuk A3 landscape) dan skala 100% jika didukung.</li>
<li>Periksa pratinjau, urutan halaman, margin dan ruang lipatan. Jumlah halaman booklet dibulatkan ke kelipatan empat.</li>
<li>Cetak uji, lipat menjadi A4 dan periksa seluruh halaman sebelum mencetak minuta.</li>
</ol>
<p class="note">Unduhan tidak mencatat bahwa dokumen telah dicetak atau ditandatangani. Mode Master / Pengujian bukan akta resmi.</p>
</details>
</section>
<section class="en-card" style="margin:16px 0;padding:16px">
<div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap"><h3>Riwayat Dokumen Word</h3><a class="en-btn en-btn-outline" href="{{ route('layanan.akta-drafts.show',$draft->uuid) }}">Muat Ulang Riwayat</a></div>
@if(session('print_ready_success'))<p role="status" style="color:#15803d">{{ session('print_ready_success') }}</p>@endif
@error('action')<p role="alert">{{ $message }}</p>@enderror
<p class="note">Tetapkan satu dokumen yang sudah diperiksa sebagai Siap Cetak. Penetapan bukan pengesahan akta. Perubahan data membatalkan penetapan.</p>
<p class="note">Dokumen tersimpan privat. Generate ulang membuat versi baru. Unduh ulang tidak mengubah versi.</p>
<div class="scroll en-table-wrap"><table class="en-table"><thead><tr><th>Versi Dokumen</th><th>Versi Data</th><th>Mode</th><th>Sumber / Catatan</th><th>Tanggal Dibuat</th><th>Pembuat</th><th>Ukuran</th><th>Status Cetak</th><th>Aksi</th></tr></thead><tbody>
@forelse($documents as $document)
<tr><td><strong>V{{ $document->versi_dokumen }}</strong> @if($loop->first)<span style="color:#15803d;font-weight:600">Terbaru</span>@endif</td><td>{{ $document->versi_data }} @if((int)$document->versi_data !== (int)$draft->version)<small>(data lama)</small>@endif</td><td>{{ ['tanpa_nomor'=>'Tanpa Nomor','dengan_nomor'=>'Dengan Nomor'][$document->mode_dokumen] ?? $document->mode_dokumen }}</td><td>{{ $document->sumber_dokumen==='upload'?'Upload revisi':'Generate dari sistem' }}
@if($document->dokumen_sumber_id)<div><small>Asal: {{ $revisionById->has($document->dokumen_sumber_id) ? 'V'.$revisionById->get($document->dokumen_sumber_id)->versi_dokumen : 'Tidak tersedia' }}</small></div>@endif
@if($document->catatan_revisi)<div style="white-space:pre-wrap;overflow-wrap:anywhere;max-width:280px">{{ $document->catatan_revisi }}</div>@endif
</td><td>{{ $document->created_at?->format('d-m-Y H:i') }}</td><td>ID {{ $document->created_by }}</td><td>{{ number_format($document->ukuran_file/1024,1,',','.') }} KB</td><td>
@if($document->status==='siap_cetak')
<strong style="color:#15803d">Siap Cetak</strong><div><small>ID {{ $document->siap_cetak_by }} — {{ $document->siap_cetak_at ? \Illuminate\Support\Carbon::parse($document->siap_cetak_at)->format('d-m-Y H:i') : '-' }}</small></div>
@else <span>Arsip</span> @endif
</td><td><a class="en-btn en-btn-outline" href="{{ route('layanan.akta-drafts.documents.word',['uuid'=>$draft->uuid,'documentUuid'=>$document->uuid]) }}">Unduh Word</a>
@if($document->status==='siap_cetak' || ($document->status==='draft' && (int)$document->versi_data===(int)$draft->version))
<form method="POST" data-print-ready action="{{ route('layanan.akta-drafts.documents.print-ready',['uuid'=>$draft->uuid,'documentUuid'=>$document->uuid]) }}" style="margin-top:6px">
@csrf
<input type="hidden" name="version" value="{{ $draft->version }}">
<input type="hidden" name="action" value="{{ $document->status==='siap_cetak'?'cancel':'set' }}">
<button type="submit" class="en-btn en-btn-outline">{{ $document->status==='siap_cetak'?'Batalkan Penetapan':'Tetapkan Siap Cetak' }}</button>
</form>
@else <small>Data lama / tidak tersedia</small> @endif
</td></tr>
@empty<tr><td colspan="9">Belum ada dokumen Word tersimpan.</td></tr>@endforelse
</tbody></table></div>
<details style="margin-top:16px"><summary>Riwayat Penetapan Siap Cetak (50 terakhir)</summary>
<div class="scroll en-table-wrap"><table class="en-table"><thead><tr><th>Waktu</th><th>Versi</th><th>Aktivitas</th><th>Pengguna</th></tr></thead><tbody>
@forelse($printEvents as $event)
<tr><td>{{ \Illuminate\Support\Carbon::parse($event->created_at)->format('d-m-Y H:i') }}</td><td>V{{ $revisionById->get($event->akta_document_id)?->versi_dokumen }}</td><td>{{ ['set'=>'Ditetapkan','replace'=>'Digantikan','cancel'=>'Dibatalkan','data_changed'=>'Data berubah'][$event->event] ?? $event->event }}</td><td>ID {{ $event->user_id }}</td></tr>
@empty<tr><td colspan="4">Belum ada aktivitas.</td></tr>@endforelse
</tbody></table></div></details></section>
<script>
document.querySelectorAll('form[data-print-ready]').forEach(form=>{
 form.addEventListener('submit',async e=>{
  e.preventDefault(); if(form.dataset.busy==='1')return; form.dataset.busy='1';
  const cancel=form.elements.namedItem('action').value==='cancel';
  const message=cancel?'Batalkan penetapan dokumen ini?':'Tetapkan dokumen ini siap cetak dan gantikan penetapan sebelumnya jika ada?';
  try { const swal=window.eNotariusAktaSwal; const ok=swal?.fire ? (await swal.fire({title:message,icon:'question',showCancelButton:true,confirmButtonText:'Ya',cancelButtonText:'Batal'})).isConfirmed : window.confirm(message); if(ok){HTMLFormElement.prototype.submit.call(form);return;} } finally {form.dataset.busy='0';}
 });
});
</script>
<div class="ap3-mode"><strong>Mode Master / Pengujian</strong> &mdash; bukan akta resmi.</div>
<div class="stats ap3-summary-grid">@foreach(['Nomor Akta (uji)'=>$val($get('kepala_akta.nomor')),'Tanggal Akta'=>$val($get('kepala_akta.tanggal')),'Jumlah Penghadap'=>count($get('penghadap',[])).' orang','Modal Dasar (Rp)'=>$rp($get('permodalan.modal_dasar')),'Modal Disetor (Rp)'=>$rp($get('permodalan.modal_disetor')),'Persentase Modal Disetor'=>($get('permodalan.persen_disetor') === '' ? 'Belum diisi' : rtrim((string)$get('permodalan.persen_disetor'), '%').'%')] as $label=>$value)<div class="tile en-summary"><small class="en-label">{{ $label }}</small><strong>{{ $value }}</strong></div>@endforeach</div>
<style id="enotarius-accordion-toolbar-polish">
#ap3 .toolbar, #m2a .m2-toolbar { display:flex !important; align-items:center; justify-content:flex-start !important; flex-wrap:wrap; gap:8px; width:100%; box-sizing:border-box; }
#ap3 .toolbar > strong, #m2a .m2-toolbar > strong { flex:1 1 auto; margin:0; }
#ap3 .toolbar > div { display:flex; flex-wrap:wrap; gap:8px; justify-content:flex-end; margin-left:auto; }
#ap3 .toolbar button, #m2a .m2-toolbar button { margin:0 !important; white-space:nowrap; flex:0 0 auto; }
#m2a .m2-toolbar > button[data-m2-action="open"] { margin-left:auto !important; }
@media(max-width:480px) { #ap3 .toolbar > strong, #m2a .m2-toolbar > strong { flex-basis:100%; } }
</style>
<div class="toolbar"><strong>Rincian Data Akta</strong><div><button class="en-btn en-btn-outline" type="button" data-open="1">Buka Semua</button><button class="en-btn en-btn-outline" type="button" data-open="0">Tutup Semua</button></div></div>
@foreach($sections as $i=>$title)
<details class="en-accordion" @if($i===1) open @endif><summary><span class="section-no">{{ sprintf('%02d',$i+1) }}</span><span>{{ $title }}</span></summary>
@if($i===0)<p>Mode Master / Pengujian — tidak terkait Order.</p>
@elseif(isset($maps[$i]))<dl>@foreach($maps[$i] as $k=>$label)@php $v=$get($keys[$i].'.'.$k); if($k==='tahun'&&$get('perseroan.jangka_waktu')!=='limited')continue; if($k==='jangka_waktu')$v=['unlimited'=>'Tidak terbatas','limited'=>'Terbatas'][$v]??''; if($k==='pembacaan')$v=['read'=>'Dibacakan oleh Notaris','exception'=>'Tidak dibacakan (perlu verifikasi syarat)'][$v]??''; if(in_array($k,['modal_dasar','nominal_saham','modal_disetor']))$v=$rp($v); if($k==='persen_disetor'&&$v!=='')$v.='%'; @endphp<div><dt>{{ $label }}</dt><dd>{{ $val($v) }}</dd></div>@endforeach</dl>
@elseif($i===3||$i===9)@foreach($get($i===3?'penghadap':'saksi',[]) as $person)<article class="en-identity"><h3>{{ $i===3?'Penghadap':'Saksi' }} {{ $loop->iteration }} — {{ $val($person['nama']??'') }}</h3><dl>@foreach($identity as $k=>$label)@if(array_key_exists($k,$person))<div><dt>{{ $label }}</dt><dd>{{ $val($person[$k]) }}</dd></div>@endif @endforeach @if($i===3&&!empty($person['alamat']))<div><dt>Referensi alamat draft lama</dt><dd>{{ $name($person['alamat']) }}</dd></div>@endif</dl>@if($i===3)<h3>Kapasitas Bertindak</h3><p>{{ implode(', ',array_map(fn($c)=>['self'=>'Diri sendiri','individual'=>'Mewakili perorangan','corporate'=>'Mewakili badan hukum'][$c]??$c,$person['kapasitas']??[])) ?: 'Belum ditentukan' }}</p>@foreach($person['pihak_diwakili']??[] as $rep)<article class="en-identity"><h3>{{ $val($rep['nama']??'') }}</h3><dl>@foreach(['jabatan'=>'Jabatan','dasar_kewenangan'=>'Dasar kewenangan'] as $k=>$label)<div><dt>{{ $label }}</dt><dd>{{ $val($rep[$k]??'') }}</dd></div>@endforeach @foreach($identity+['jenis'=>'Jenis badan hukum','kode_pos'=>'Kode pos'] as $k=>$label)@if(isset($rep['identitas'][$k]))<div><dt>{{ $label }}</dt><dd>{{ $val($rep['identitas'][$k]) }}</dd></div>@endif @endforeach</dl>@foreach(['dokumen_pendirian'=>'Dokumen pendirian','akta_perubahan'=>'Akta perubahan'] as $key=>$label)@foreach($rep['identitas'][$key]??[] as $doc)<h3>{{ $label }} {{ $loop->iteration }}</h3><dl>@foreach(['jenis_dokumen'=>'Jenis dokumen','nomor'=>'Nomor','tanggal'=>'Tanggal','nama_notaris'=>'Nama Notaris','provinsi'=>'Provinsi Notaris','kabupaten'=>'Kedudukan Notaris','wilayah_kerja'=>'Wilayah kerja Notaris','nomor_akta'=>'Nomor akta','tanggal_akta'=>'Tanggal akta','sk_nomor'=>'Nomor SK','sk_tanggal'=>'Tanggal SK','sp_nomor'=>'Nomor SP','sp_tanggal'=>'Tanggal SP'] as $k=>$label)@if(isset($doc[$k]))<div><dt>{{ $label }}</dt><dd>{{ $val($doc[$k]) }}</dd></div>@endif @endforeach</dl>@endforeach @endforeach</article>@endforeach @endif</article>@endforeach
@elseif($i===5)<div class="scroll en-table-wrap"><table class="en-table ap3-kbli-table"><thead><tr><th>Kode KBLI</th><th>Judul KBLI</th><th>Uraian</th></tr></thead><tbody>@forelse($get('kbli',[]) as $r)<tr>@foreach(['kode','judul','uraian'] as $k)<td>{{ $val($r[$k]??'') }}</td>@endforeach</tr>@empty<tr><td colspan="3">Belum diisi</td></tr>@endforelse</tbody></table></div>
@elseif($i===7)<div class="scroll en-table-wrap"><table class="r1d-share-preview en-table"><thead><tr><th>Nama pemegang saham</th><th>Jumlah saham</th><th>Nilai saham (Rp)</th><th>Kepemilikan</th></tr></thead><tbody>@forelse($get('pemegang_saham',[]) as $r)<tr><td>{{ $name($r['penghadap_id']??'') }}</td><td>{{ $val($r['jumlah_saham']??'') }}</td><td>{{ $rp($r['nilai']??'') }}</td><td>{{ $val(preg_replace(['/([0-9]),00%$/', '/([0-9],[0-9])0%$/'], ['$1%', '$1%'], (string)($r['persentase']??''))) }}</td></tr>@empty<tr><td colspan="4">Belum diisi</td></tr>@endforelse</tbody>@if(count($holders)>0)<tfoot><tr><th scope="row">Total</th><td>{{ $formatCount($totalShares) }}</td><td>{{ $formatCount($totalValue) }}</td><td>{{ $totalPercent }}</td></tr></tfoot>@endif</table></div>
@elseif($i===8)@foreach(['direksi'=>'Direksi','komisaris'=>'Dewan Komisaris'] as $k=>$label)<h3>{{ $label }}</h3>
@forelse($get('pengurus.'.$k,[]) as $r)
<article class="en-identity board-card"><div class="board-head"><strong>{{ ($r['penghadap_id']??'')==='other' ? $val(data_get($r,'identitas_lain.nama')) : $name($r['penghadap_id']??'') }}</strong><span class="board-role">{{ $val($r['jabatan']??'') }}</span></div>
@if(($r['penghadap_id']??'')==='other')<dl>@foreach(['nama','sapaan','gelar','warga','nik','paspor','lahir','tanggal','tempat_lahir','tanggal_lahir','pekerjaan','provinsi','kabupaten','kecamatan','desa','jalan','rt','rw','kode_pos','alamat'] as $f)@if(isset($r['identitas_lain'][$f]))<div><dt>{{ $identity[$f]??ucfirst(str_replace('_',' ',$f)) }}</dt><dd>{{ $val(data_get($r,'identitas_lain.'.$f)) }}</dd></div>@endif @endforeach</dl>@endif
</article>@empty<p class="en-message">Belum diisi</p>@endforelse @endforeach
@endif
</details>@endforeach
<p class="note">Data merupakan snapshot draft, belum divalidasi untuk finalisasi akta. Edit Data tersedia untuk memperbarui draft.</p><a class="en-btn en-btn-outline" href="{{ route('layanan.akta-drafts.index') }}">Kembali ke Daftar Minuta</a>
</div><script>(function(){const root=document.getElementById('ap3');root.querySelectorAll('[data-open]').forEach(b=>b.addEventListener('click',()=>root.querySelectorAll('details').forEach(d=>d.open=b.dataset.open==='1')));})();</script>
<script>
(function(){
 const root=document.getElementById('ap3');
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
