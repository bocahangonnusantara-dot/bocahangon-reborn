@extends('layouts.app')
@section('title', 'Peraturan')
@section('page-title', 'Peraturan')
@section('content')
<div class="en-home en-reference en-reference-peraturan">
    <section class="en-home-hero"><div><span class="en-home-kicker">PUSAT REFERENSI HUKUM</span><h2>Peraturan</h2><p>Referensi peraturan perundang-undangan untuk menunjang pekerjaan Notaris & PPAT.</p></div></section>
    @if(session('success'))<p class="pk-success" role="status">{{ session('success') }}</p>@endif
<section class="en-home-card"><h3>Pencarian Peraturan</h3><form method="GET" action="{{ route('peraturan') }}" class="pr-search" id="pr-live-form"><input aria-label="Cari peraturan" name="q" maxlength="200" value="{{ $q }}" placeholder="Cari nomor, tahun, judul atau kata kunci..."><select name="kategori" aria-label="Kategori"><option value="">Semua kategori</option>@foreach($kategori as $k)<option value="{{ $k->id }}" @selected((string)$kid===(string)$k->id)>{{ $k->nama }}</option>@endforeach</select><button class="pk-button">Cari</button><a href="{{ route('peraturan') }}">Reset</a></form><p id="pr-live-status" role="status" aria-live="polite"></p></section>
<div id="pr-live-results" style="display:contents">
@if(!$q && !$kid)<section><div class="en-home-heading"><h3>Kategori Peraturan</h3><div class="pr-actions"><a class="pk-button" href="{{ route('peraturan.kategori') }}">Kelola Kategori</a><a class="pk-button" href="{{ route('peraturan.create') }}">+ Tambah Peraturan</a></div></div><div class="en-reference-grid">
    @forelse($kategori as $item)
        <a href="{{ route('peraturan',['kategori'=>$item->id]) }}" class="en-home-card en-reference-item"><span class="en-home-icon" aria-hidden="true">§</span><h4>{{ $item->nama }}</h4><p>{{ $item->deskripsi }}</p><small>{{ $item->peraturan_count }} Peraturan</small></a>
    @empty<p>Belum ada kategori aktif.</p>@endforelse
    </div></section>@endif
    <section class="en-home-card"><div class="en-home-heading"><h3>{{ $q || $kid ? 'Hasil Pencarian' : 'Koleksi Peraturan' }} ({{ $terbaru->total() }})</h3>@if($q || $kid)<a class="pk-button" href="{{ route('peraturan.create') }}">+ Tambah Peraturan</a>@endif</div><div class="pk-scroll"><table class="pk-table"><thead><tr><th>Identitas</th><th>Judul</th><th>Kategori</th><th>Aksi</th></tr></thead><tbody>@forelse($terbaru as $p)<tr><td>{{ $p->jenis_peraturan }} {{ $p->nomor }}/{{ $p->tahun }}<br>{{ $p->instansi_penerbit }}</td><td>@if($p->pdf_path)<a class="pr-title" target="_blank" rel="noopener" href="{{ route('peraturan.pdf',$p) }}">{{ $p->judul }}</a>@else{{ $p->judul }} <small>(PDF belum tersedia)</small>@endif</td><td>{{ $p->kategori->pluck('nama')->implode(', ') }}</td><td><div class="pr-actions">@if($p->pdf_path)<a href="{{ route('peraturan.download',$p) }}">Download</a>@endif<a href="{{ route('peraturan.edit',$p) }}">Edit</a><form method="POST" action="{{ route('peraturan.destroy',$p) }}" data-pr-delete="true">@csrf @method('DELETE')<button type="submit" class="pr-delete">Hapus</button></form></div></td></tr>@empty<tr><td colspan="4">Belum ada dokumen peraturan yang ditambahkan.</td></tr>@endforelse</tbody></table></div>{{ $terbaru->links() }}</section>
</div>
</div>
<script>
(() => {
 const form = document.getElementById('pr-live-form');
 const region = document.getElementById('pr-live-results');
 const status = document.getElementById('pr-live-status');
 if (!form || !region || !status) return;
 const q = form.elements.namedItem('q'), category = form.elements.namedItem('kategori');
 let timer, controller, version = 0;
 function urlForForm() {
   const url = new URL(form.action, location.href);
   if (q.value.trim()) url.searchParams.set('q', q.value.trim());
   if (category.value) url.searchParams.set('kategori', category.value);
   return url;
 }
 function cancel() { clearTimeout(timer); controller?.abort(); return ++version; }
 async function load(url, token) {
   controller = new AbortController();
   status.textContent = 'Mencari...';
   region.setAttribute('aria-busy', 'true');
   try {
     const response = await fetch(url, {signal:controller.signal, credentials:'same-origin', cache:'no-store', headers:{Accept:'text/html'}});
     if (!response.ok || response.redirected) throw new Error('Response tidak sesuai');
     const doc = new DOMParser().parseFromString(await response.text(), 'text/html');
     const next = doc.getElementById('pr-live-results');
     if (!next) throw new Error('Hasil tidak tersedia');
     if (token !== version) return;
     region.replaceChildren(...Array.from(next.childNodes).map(n=>document.importNode(n,true)));
     history.replaceState(history.state, '', url);
     status.textContent = '';
   } catch (error) {
     if (token === version && error.name !== 'AbortError') status.textContent = 'Pencarian gagal. Tekan Cari untuk mencoba kembali.';
   } finally { if (token === version) region.removeAttribute('aria-busy'); }
 }
 function schedule(delay) {
   const token = cancel();
   status.textContent = 'Mencari...';
   timer = setTimeout(()=>load(urlForForm(), token), delay);
 }
 q.addEventListener('input', e=>{if (!e.isComposing) schedule(300);});
 q.addEventListener('compositionend', ()=>schedule(300));
 category.addEventListener('change', ()=>schedule(0));
 form.addEventListener('submit', e=>{e.preventDefault(); schedule(0);});
 form.querySelector('a').addEventListener('click', e=>{
   if (e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) return;
   e.preventDefault(); q.value=''; category.value=''; schedule(0);
 });
 region.addEventListener('click', e=>{
   const a = e.target.closest('a');
   if (!a || e.defaultPrevented || e.button !== 0 || e.ctrlKey || e.metaKey || e.shiftKey || e.altKey || a.target) return;
   const url = new URL(a.href, location.href), base = new URL(form.action, location.href);
   if (url.origin !== base.origin || url.pathname !== base.pathname) return;
   e.preventDefault(); q.value=url.searchParams.get('q')||''; category.value=url.searchParams.get('kategori')||'';
   load(url, cancel());
 });
})();
</script>
@endsection
