@extends('layouts.app')
@section('page-title','Daftar Draft Minuta Akta')
@section('content')
<link rel="stylesheet" href="{{ asset('css/enotarius-design-system.css') }}?v=3D3A52BA">
<style>
#ad4{display:grid;gap:18px;font-size:14px;min-width:0}
#ad4 .en-page-header{background:linear-gradient(120deg,var(--en-navy),#344767);padding:26px}
#ad4 .back{color:#e2e8f0;text-decoration:none;font-size:13px;display:inline-block;margin-bottom:12px}
#ad4 .hero-copy p{color:#cbd5e1;margin:8px 0 0}
#ad4 .mode{display:flex;align-items:center;gap:10px;color:#475569;font-size:13px}
#ad4 .mode strong{color:var(--en-navy)}
#ad4 .stats{grid-template-columns:repeat(auto-fit,minmax(min(100%,180px),1fr))}
#ad4 .en-summary{position:relative;padding:20px;border-top:3px solid var(--en-primary)}
#ad4 .en-summary .en-value{display:block;font-size:30px;margin-top:8px}
#ad4 .heading{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:16px}
#ad4 h2{font-size:19px;font-weight:700;margin:0}
#ad4 .muted{color:var(--en-muted);font-size:13px}
#ad4 .search{display:flex;gap:10px;align-items:flex-end;flex-wrap:wrap;margin-bottom:16px}
#ad4 .search-field{flex:1;min-width:min(100%,240px)}
#ad4 .en-table{min-width:1000px;font-size:13px}
#ad4 .en-table th{font-size:12px;white-space:nowrap;text-align:left}
#ad4 .en-table td{vertical-align:middle}
#ad4 .en-table tbody tr:hover{background:#f8fafc}
#ad4 .en-table td:nth-child(2),#ad4 .en-table td:nth-child(3),#ad4 .en-table td:nth-child(6),#ad4 .en-table td:nth-child(7){white-space:nowrap;font-variant-numeric:tabular-nums}
#ad4 .en-table td:nth-child(4){min-width:150px;overflow-wrap:anywhere}
#ad4 .en-table td:nth-child(8),#ad4 .en-table th:nth-child(8){text-align:right}
#ad4 .status{display:inline-flex;align-items:center;gap:6px;background:#eef2ff;color:#3730a3;border-radius:999px;padding:5px 10px;font-size:12px;font-weight:600}
#ad4 .status:before{content:'';width:6px;height:6px;border-radius:50%;background:currentColor}
#ad4 .actions{flex-wrap:nowrap;gap:6px}
#ad4 .actions .en-btn{font-size:12px;min-height:36px;padding:7px 10px;white-space:nowrap}
#ad4 .actions .en-btn-danger{background:#fff;color:var(--en-danger);border-color:#fecaca}
#ad4 .actions .en-btn-danger:hover{background:#fef2f2}
#ad4 .pager{display:flex;justify-content:center;align-items:center;gap:12px;flex-wrap:wrap;margin-top:18px}
#ad4 .empty{text-align:center;padding:36px 16px;color:var(--en-muted)}
#ad4 .en-table-wrap:focus-visible{outline:2px solid var(--en-primary);outline-offset:2px}
@media(max-width:640px){#ad4 .en-page-header{padding:18px}#ad4 .search-field{flex-basis:100%}#ad4 .actions{flex-wrap:nowrap}}
</style>
<div id="ad4" class="en-ds">
<header class="en-page-header">
    <div class="hero-copy">
        <a class="back" href="{{ $layananId ? url($catalog[$layananId]['back']) : route('layanan') }}">&larr; Kembali</a>
        <div class="en-breadcrumb">Layanan / Master Akta</div>
        <h1>Daftar Draft Minuta Akta{{ $layananId ? ' — '.$catalog[$layananId]['title'] : '' }}</h1>
        <p>Kelola penyusunan dan penyimpanan draft minuta akta.</p>
    </div>
    <a class="en-btn en-btn-primary" href="{{ $layananId ? route('layanan.master-akta-m1',['layananId'=>$layananId,'dokumen'=>'minuta','create'=>1]) : route('layanan') }}">{{ $layananId ? '+ Draft Baru' : '+ Pilih Layanan' }}</a>
    @if($layananId)<a class="en-btn en-btn-outline" href="{{ route('layanan.akta-drafts.index') }}">Semua Draft</a>@endif
</header>
<div class="en-message mode"><span><strong>Mode Master / Pengujian</strong> &mdash; bukan akta resmi. Draft milik pengguna pada kantor aktif.</span></div>
<div class="stats en-grid">
    @foreach(['Total Minuta'=>$total,'Draft Pengujian'=>$total,'Hasil Pencarian'=>$drafts->total()] as $label=>$value)
        <div class="en-summary"><span class="en-label">{{ $label }}</span><strong class="en-value">{{ $value }}</strong></div>
    @endforeach
</div>
<section class="en-card" aria-labelledby="ad4-heading">
    <div class="heading"><h2 id="ad4-heading">Daftar Minuta Akta</h2><span class="muted">{{ $drafts->total() }} hasil</span></div>
    <form class="search" method="GET" action="{{ route('layanan.akta-drafts.index') }}">
        <div class="search-field"><label class="en-label" for="ad4-q">Pencarian</label><input class="en-control" id="ad4-q" name="q" value="{{ $q }}" maxlength="200" placeholder="Judul, nama badan usaha atau nomor akta"></div>
        @if($layananId)<input type="hidden" name="layanan_id" value="{{ $layananId }}">@else<div class="search-field"><label class="en-label" for="ad4-service">Jenis layanan</label><select class="en-control" id="ad4-service" name="layanan_id"><option value="">Semua layanan</option>@foreach($options as $id)<option value="{{ $id }}" @selected($layananId===(int)$id)>{{ $catalog[$id]['title']??('Layanan '.$id) }}</option>@endforeach</select></div>@endif<button class="en-btn en-btn-primary" type="submit">Cari</button><a class="en-btn en-btn-outline" href="{{ route('layanan.akta-drafts.index',$layananId ? ['layanan_id'=>$layananId] : []) }}">Reset</a>
    </form>
    @error('q')<p class="en-message en-message-error" role="alert">{{ $message }}</p>@enderror
    <div class="en-table-wrap" tabindex="0" role="region" aria-label="Tabel daftar minuta, dapat digulir horizontal"><table class="en-table"><thead><tr><th>No.</th><th>Nomor (uji)</th><th>Tanggal Akta</th><th>Layanan / Nama Badan Usaha</th><th>Status</th><th>Dibuat</th><th>Perubahan terakhir</th><th>Versi</th><th>Aksi</th></tr></thead><tbody>
@forelse($drafts as $draft)
@php $nama=data_get($draft->data_formulir,'perseroan.nama') ?: data_get($draft->data_formulir,'identitas_entitas.nama'); $jenis=$catalog[$draft->layanan_id]['title']??$draft->judul; $nomor=data_get($draft->data_formulir,'kepala_akta.nomor'); $tanggal=data_get($draft->data_formulir,'kepala_akta.tanggal'); if(is_string($tanggal)&&preg_match('/^\d{4}-\d{2}-\d{2}$/D',$tanggal)) $tanggal=implode('-',array_reverse(explode('-',$tanggal)));  @endphp
<tr><td>{{ $drafts->firstItem()+$loop->index }}</td><td>{{ is_scalar($nomor)&&trim((string)$nomor)!==''?$nomor:'-' }}</td><td>{{ is_scalar($tanggal)&&trim((string)$tanggal)!==''?$tanggal:'-' }}</td><td><strong>{{ $jenis }}</strong><br><span class="muted">{{ is_scalar($nama)&&trim((string)$nama)!==''?$nama:'Belum diisi' }}</span></td><td><span class="status">Draft</span></td><td>{{ $draft->created_at?->format('d-m-Y H:i') }}</td><td>{{ $draft->updated_at?->format('d-m-Y H:i') }}</td><td>{{ $draft->version }}</td><td><div class="actions en-actions"><a class="en-btn en-btn-outline" href="{{ route('layanan.akta-drafts.show',$draft->uuid) }}">Preview</a><a class="en-btn en-btn-outline" href="{{ route('layanan.master-akta-m1',['layananId'=>$draft->layanan_id,'dokumen'=>'minuta','edit_draft'=>$draft->uuid]) }}">Edit Data</a><button type="button" class="en-btn en-btn-danger ad4-delete" data-url="{{ route('layanan.akta-drafts.destroy',$draft->uuid) }}" data-version="{{ $draft->version }}">Hapus</button></div></td></tr>
@empty<tr><td colspan="9" class="empty">{{ ($q!=='' || $layananId) ? 'Tidak ada minuta yang sesuai dengan pencarian.' : 'Belum ada minuta. Klik + Pilih Layanan untuk memulai.' }}</td></tr>@endforelse
</tbody></table></div><div class="pager">@if($drafts->previousPageUrl())<a class="en-btn en-btn-outline" href="{{ $drafts->previousPageUrl() }}">Sebelumnya</a>@endif<span>Halaman {{ $drafts->currentPage() }} / {{ $drafts->lastPage() }}</span>@if($drafts->nextPageUrl())<a class="en-btn en-btn-outline" href="{{ $drafts->nextPageUrl() }}">Berikutnya</a>@endif</div></section></div>
<script>
 document.addEventListener('click',async function(e){
  const btn=e.target.closest('.ad4-delete'); if(!btn||btn.disabled)return;
  const swal=window.eNotariusAktaSwal;
  if(!swal){alert('Notifikasi belum siap. Muat ulang halaman.');return;}
  btn.disabled=true; let deleted=false;
  try {
   const answer=await swal.fire({icon:'warning',title:'Hapus Draft Akta?',text:'Draft pengujian ini akan dihapus permanen.',showCancelButton:true,confirmButtonText:'Ya, Hapus Draft',cancelButtonText:'Batal',confirmButtonColor:'#b42332',reverseButtons:true});
   if(!answer.isConfirmed)return;
   swal.fire({title:'Menghapus...',allowOutsideClick:false,allowEscapeKey:false,didOpen:()=>swal.showLoading()});
   const response=await fetch(btn.dataset.url,{method:'DELETE',credentials:'same-origin',headers:{'Accept':'application/json','Content-Type':'application/json','X-CSRF-TOKEN':@json(csrf_token())},body:JSON.stringify({version:Number(btn.dataset.version)})});
   if(!response.ok){await swal.fire({icon:'warning',title:'Draft tidak dihapus',text:response.status===409?'Draft berubah atau memiliki riwayat dokumen/cetak. Muat ulang daftar.':'Permintaan ditolak. Muat ulang daftar dan periksa akses.'});return;}
   deleted=true; await swal.fire({icon:'success',title:'Berhasil!',text:'Draft berhasil dihapus.'}); location.reload();
  } catch(error){await swal.fire({icon:'error',title:'Status penghapusan belum pasti',text:'Muat ulang daftar sebelum mencoba kembali.'});} finally {if(!deleted)btn.disabled=false;}
 });
</script>
@endsection
