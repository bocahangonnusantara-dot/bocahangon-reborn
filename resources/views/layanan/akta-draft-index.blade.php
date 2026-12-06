@extends('layouts.app')
@section('page-title','Daftar Draft Akta')
@section('content')
<style>
#ad4{color:#25334f;font-size:14px}#ad4 .hero{background:#252f48;color:white;padding:24px;border-radius:14px}#ad4 h1{font-size:26px;font-weight:700;margin:8px 0}#ad4 .btn{display:inline-block;background:#25334f;color:white;border-radius:8px;padding:10px 15px;text-decoration:none;font-weight:600}#ad4 .hero .btn{background:white;color:#25334f;margin-top:14px}#ad4 .panel{background:white;border:1px solid #dce5ef;border-radius:12px;padding:18px;margin:16px 0}#ad4 .search{display:flex;flex-wrap:wrap;gap:10px;align-items:center}#ad4 input{border:1px solid #cbd5e1;border-radius:8px;padding:10px;flex:1;min-width:180px}#ad4 .scroll{overflow:auto}#ad4 table{width:100%;border-collapse:collapse}#ad4 th,#ad4 td{padding:14px 10px;text-align:left;border-bottom:1px solid #e2e8f0;vertical-align:middle}#ad4 th{background:#f1f5f9}#ad4 .muted{color:#64748b;font-size:12px}#ad4 .actions{display:flex;gap:8px;flex-wrap:wrap}#ad4 .pager{display:flex;gap:12px;align-items:center;flex-wrap:wrap;margin-top:18px}
</style>
<div id="ad4">
<div class="hero"><small>LAYANAN / AKTA NOTARIS / PT PMDN</small><h1>Daftar Draft Minuta Akta</h1><p>Mode Master / Pengujian — bukan akta resmi.</p><a class="btn" href="{{ route('layanan.master-akta-m1',['layananId'=>92,'dokumen'=>'minuta']) }}">+ Buat Draft Baru</a></div>
<div class="panel"><strong>Total Draft: {{ $total }}</strong><p class="muted">Minuta Akta Pendirian PT PMDN • Draft milik pengguna pada kantor aktif</p></div>
<div class="panel"><form class="search" method="GET" action="{{ route('layanan.akta-drafts.index') }}"><label for="ad4-q">Pencarian</label><input id="ad4-q" name="q" value="{{ $q }}" maxlength="200" placeholder="Nama Perseroan atau nomor akta"><button class="btn" type="submit">Cari</button><a href="{{ route('layanan.akta-drafts.index') }}">Reset</a></form>@error('q')<p>{{ $message }}</p>@enderror</div>
<div class="panel"><p class="muted">{{ $drafts->total() }} hasil</p><div class="scroll"><table><thead><tr><th>Nama Perseroan</th><th>Nomor (uji)</th><th>Dibuat</th><th>Perubahan terakhir</th><th>Versi</th><th>Aksi</th></tr></thead><tbody>
@forelse($drafts as $draft)
@php $nama=data_get($draft->data_formulir,'perseroan.nama'); $nomor=data_get($draft->data_formulir,'kepala_akta.nomor'); @endphp
<tr><td><strong>{{ is_scalar($nama)&&trim((string)$nama)!==''?$nama:'Belum diisi' }}</strong><div class="muted">{{ $draft->judul }}</div></td><td>{{ is_scalar($nomor)&&trim((string)$nomor)!==''?$nomor:'—' }}</td><td>{{ $draft->created_at?->format('d-m-Y H:i') }}</td><td>{{ $draft->updated_at?->format('d-m-Y H:i') }}</td><td>{{ $draft->version }}</td><td><div class="actions"><a class="btn" href="{{ route('layanan.akta-drafts.show',$draft->uuid) }}">Preview</a><a class="btn" href="{{ route('layanan.master-akta-m1',['layananId'=>92,'dokumen'=>'minuta','edit_draft'=>$draft->uuid]) }}">Edit Data</a><button type="button" class="btn ad4-delete" style="background:#b42332" data-url="{{ route('layanan.akta-drafts.destroy',$draft->uuid) }}" data-version="{{ $draft->version }}">Hapus</button></div></td></tr>
@empty<tr><td colspan="6">Tidak ada draft yang sesuai.</td></tr>@endforelse
</tbody></table></div><div class="pager">@if($drafts->previousPageUrl())<a class="btn" href="{{ $drafts->previousPageUrl() }}">Sebelumnya</a>@endif<span>Halaman {{ $drafts->currentPage() }} / {{ $drafts->lastPage() }}</span>@if($drafts->nextPageUrl())<a class="btn" href="{{ $drafts->nextPageUrl() }}">Berikutnya</a>@endif</div></div></div>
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
   if(!response.ok){await swal.fire({icon:'warning',title:'Draft tidak dihapus',text:response.status===409?'Versi draft berubah. Muat ulang daftar.':'Permintaan ditolak. Muat ulang daftar dan periksa akses.'});return;}
   deleted=true; await swal.fire({icon:'success',title:'Berhasil!',text:'Draft berhasil dihapus.'}); location.reload();
  } catch(error){await swal.fire({icon:'error',title:'Status penghapusan belum pasti',text:'Muat ulang daftar sebelum mencoba kembali.'});} finally {if(!deleted)btn.disabled=false;}
 });
</script>
@endsection
