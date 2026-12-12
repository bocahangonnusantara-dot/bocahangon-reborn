
@extends('layouts.app')

@section('title', 'Laporan Bulanan')
@section('page-title', 'Laporan Bulanan')

@section('content')
<style>
/* m1203b2-action-colors */
a[data-m12-action="preview"] { background:#293653 !important; color:#fff !important; border-color:#293653 !important; }
a[data-m12-action="preview"]:hover { background:#1E293F !important; border-color:#1E293F !important; }
a[data-m12-action="pdf"] { background:#B8323D !important; color:#fff !important; border-color:#B8323D !important; }
a[data-m12-action="pdf"]:hover { background:#962832 !important; border-color:#962832 !important; }
a[data-m12-action="cetak"] { background:#E9B949 !important; color:#242424 !important; border-color:#E9B949 !important; }
a[data-m12-action="cetak"]:hover { background:#D5A32F !important; border-color:#D5A32F !important; }
a[data-m12-action="kembali"] { background:#64748B !important; color:#fff !important; border-color:#64748B !important; }
a[data-m12-action="kembali"]:hover { background:#475569 !important; border-color:#475569 !important; }
a[data-m12-action]:focus-visible { outline:2px solid #2563eb; outline-offset:3px; }
a[data-m12-action][aria-disabled="true"],a[data-m12-action][aria-disabled="true"]:hover { background:#e5e7eb !important; color:#64748b !important; border-color:#cbd5e1 !important; cursor:not-allowed; }
</style>

<style>
.op-dashboard{color:#1e2945;margin:0 0 24px;font-size:14px}.op-dashboard *{box-sizing:border-box}.op-head{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:16px}.op-dashboard h2{font-size:22px;font-weight:700;margin:0}.op-dashboard p{color:#64748b;margin:6px 0}.op-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(175px,1fr));gap:14px}.op-card,.op-panel{background:#fff;border:1px solid #dce2eb;border-radius:12px;padding:18px}.op-number{font-size:28px;font-weight:700;margin-top:10px}.op-btn{background:#2d395e;color:white;border:0;border-radius:7px;padding:10px 15px;font-weight:600}.op-dashboard button:disabled{opacity:.55;cursor:not-allowed}.op-toolbar{display:flex;gap:10px;flex-wrap:wrap;margin:16px 0}.op-toolbar input,.op-toolbar select{border:1px solid #cbd5e1;border-radius:7px;padding:10px;background:white;color:#1e2945}.op-toolbar input{flex:1;min-width:180px}.op-scroll{overflow-x:auto}.op-table{border-collapse:collapse;width:100%;min-width:1100px}.op-table th,.op-table td{padding:12px;border-bottom:1px solid #e2e8f0;text-align:left;white-space:nowrap}.op-table th{background:#f1f5f9;font-size:12px}.op-table .op-empty{text-align:center;white-space:normal;padding:32px;color:#64748b}.op-actions{display:flex;gap:5px;flex-wrap:wrap}.op-actions button,.op-page button{border:1px solid #cbd5e1;border-radius:5px;background:#fff;padding:6px 9px;color:#334155}.op-page{display:flex;justify-content:space-between;align-items:center;gap:8px;margin-top:15px}.op-progress{height:7px;background:#e2e8f0;border-radius:8px;overflow:hidden}.op-progress span{display:block;height:100%;background:#526a9b}.op-pending{font-size:12px;color:#64748b}.op-extra{margin-top:16px}
.m12-filter{display:flex;align-items:center;gap:8px;flex-wrap:wrap}.m12-filter select[data-report-year]{width:145px;min-width:0!important}
[data-report-dashboard] tr[hidden]{display:none!important}
</style>
<section class="op-dashboard"><div class="op-head"><div><h2>Dashboard Laporan Bulanan</h2><p>Pusat administrasi, register dan pelaporan Notaris &amp; PPAT.</p></div><span class="op-pending" id="m12-period-summary">Periode: Semua bulan dan tahun</span></div><div class="op-grid">
@foreach(['Akta Notaris','Akta PPAT','PT','CV','Wasiat','Yayasan'] as $stat)
<div class="op-card"><div>{{ $stat }}</div><div class="op-number">&mdash;</div><span class="op-pending">Belum terintegrasi</span></div>
@endforeach
</div></section>


@php
    $items = [
        ['route' => 'laporan-bulanan.notaris.index', 'icon' => 'N', 'title' => 'Laporan Bulanan Notaris', 'description' => 'Pilih buku dan laporan bulanan Notaris.'],
        ['route' => 'laporan-bulanan.ppat.index', 'icon' => 'P', 'title' => 'Laporan Bulanan PPAT', 'description' => 'Pilih buku dan laporan bulanan PPAT.'],
    ];
@endphp

<section class="laporan-bulanan-dashboard" aria-labelledby="laporan-bulanan-title">
    <header class="laporan-bulanan-dashboard-header">
        <div>
            <p class="laporan-bulanan-eyebrow">ARSIP DAN PELAPORAN</p>
            <h2 id="laporan-bulanan-title">Laporan Bulanan</h2>
            <p>Pilih kelompok laporan yang ingin dibuka.</p>
        </div>
    </header>
    <nav class="laporan-bulanan-dashboard-grid" aria-label="Jenis laporan bulanan">
        @foreach($items as $item)
            <a class="laporan-bulanan-dashboard-card" href="{{ route($item['route']) }}">
                <span class="laporan-bulanan-dashboard-icon" aria-hidden="true">{{ $item['icon'] }}</span>
                <span class="laporan-bulanan-dashboard-copy">
                    <strong>{{ $item['title'] }}</strong>
                    <span>{{ $item['description'] }}</span>
                </span>
                <span class="laporan-bulanan-dashboard-arrow" aria-hidden="true">&#8599;</span>
            </a>
        @endforeach
    </nav>
</section>


<section id="m1202r1b1" class="op-dashboard" data-report-dashboard><div class="op-panel"><h2>Daftar Buku dan Laporan</h2><p>Pilih laporan untuk melihat format tabel existing. Data dan periode aktual belum terintegrasi.</p><div class="op-toolbar"><input type="search" data-report-search placeholder="Cari buku atau laporan..." aria-label="Cari buku atau laporan"><select data-report-kind aria-label="Kategori laporan"><option value="">Semua kategori</option><option>Notaris</option><option>PPAT</option></select>
<label class="m12-filter">Bulan<select data-report-month><option value="">Semua bulan</option>@foreach(['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $i => $month)
<option value="{{ $i + 1 }}">{{ $month }}</option>
@endforeach
</select></label><label class="m12-filter">Tahun<select data-report-year aria-label="Tahun laporan"><option value="">Semua tahun</option>
@for ($reportYear = 2000; $reportYear <= now()->year; $reportYear++)
<option value="{{ $reportYear }}">{{ $reportYear }}</option>
@endfor
</select></label><button type="button" class="op-btn" data-report-reset>Reset</button></div><p data-period-note>Periode diteruskan ke tautan Preview; data laporan belum terintegrasi.</p><div class="op-scroll"><table class="op-table"><thead><tr><th>No.</th><th>Buku / Laporan</th><th>Kategori</th><th>Jumlah Data</th><th>Aksi</th></tr></thead><tbody>
<tr data-report-row data-kind="Notaris"><td data-number>1</td><td data-name>Buku Daftar Akta Notaris</td><td>Notaris</td><td>&mdash;</td><td><div class="op-actions"><a data-m12-action="preview" class="op-btn" data-report-preview style="text-decoration:none" href="{{ route('laporan-bulanan.notaris.buku-daftar-akta') }}">Preview</a><a data-m12-action="pdf" data-report-preview class="op-btn" target="_blank" rel="noopener" style="text-decoration:none" href="{{ route('laporan-bulanan.preview-output', ['book'=>'buku-daftar-akta','mode'=>'pdf']) }}">PDF</a><a data-m12-action="cetak" data-report-preview class="op-btn" target="_blank" rel="noopener" style="text-decoration:none" href="{{ route('laporan-bulanan.preview-output', ['book'=>'buku-daftar-akta','mode'=>'cetak']) }}">Cetak</a></div></td></tr>
<tr data-report-row data-kind="Notaris"><td data-number>2</td><td data-name>Buku Daftar CV</td><td>Notaris</td><td>&mdash;</td><td><div class="op-actions"><a data-m12-action="preview" class="op-btn" data-report-preview style="text-decoration:none" href="{{ route('laporan-bulanan.notaris.buku-daftar-cv') }}">Preview</a><a data-m12-action="pdf" data-report-preview class="op-btn" target="_blank" rel="noopener" style="text-decoration:none" href="{{ route('laporan-bulanan.preview-output', ['book'=>'buku-daftar-cv','mode'=>'pdf']) }}">PDF</a><a data-m12-action="cetak" data-report-preview class="op-btn" target="_blank" rel="noopener" style="text-decoration:none" href="{{ route('laporan-bulanan.preview-output', ['book'=>'buku-daftar-cv','mode'=>'cetak']) }}">Cetak</a></div></td></tr>
<tr data-report-row data-kind="Notaris"><td data-number>3</td><td data-name>Buku Daftar PT</td><td>Notaris</td><td>&mdash;</td><td><div class="op-actions"><a data-m12-action="preview" class="op-btn" data-report-preview style="text-decoration:none" href="{{ route('laporan-bulanan.notaris.buku-daftar-pt') }}">Preview</a><a data-m12-action="pdf" data-report-preview class="op-btn" target="_blank" rel="noopener" style="text-decoration:none" href="{{ route('laporan-bulanan.preview-output', ['book'=>'buku-daftar-pt','mode'=>'pdf']) }}">PDF</a><a data-m12-action="cetak" data-report-preview class="op-btn" target="_blank" rel="noopener" style="text-decoration:none" href="{{ route('laporan-bulanan.preview-output', ['book'=>'buku-daftar-pt','mode'=>'cetak']) }}">Cetak</a></div></td></tr>
<tr data-report-row data-kind="Notaris"><td data-number>4</td><td data-name>Buku Daftar Yayasan</td><td>Notaris</td><td>&mdash;</td><td><div class="op-actions"><a data-m12-action="preview" class="op-btn" data-report-preview style="text-decoration:none" href="{{ route('laporan-bulanan.notaris.buku-daftar-yayasan') }}">Preview</a><a data-m12-action="pdf" data-report-preview class="op-btn" target="_blank" rel="noopener" style="text-decoration:none" href="{{ route('laporan-bulanan.preview-output', ['book'=>'buku-daftar-yayasan','mode'=>'pdf']) }}">PDF</a><a data-m12-action="cetak" data-report-preview class="op-btn" target="_blank" rel="noopener" style="text-decoration:none" href="{{ route('laporan-bulanan.preview-output', ['book'=>'buku-daftar-yayasan','mode'=>'cetak']) }}">Cetak</a></div></td></tr>
<tr data-report-row data-kind="Notaris"><td data-number>5</td><td data-name>Buku Daftar Legalisasi</td><td>Notaris</td><td>&mdash;</td><td><div class="op-actions"><a data-m12-action="preview" class="op-btn" data-report-preview style="text-decoration:none" href="{{ route('laporan-bulanan.notaris.buku-daftar-legalisasi') }}">Preview</a><a data-m12-action="pdf" data-report-preview class="op-btn" target="_blank" rel="noopener" style="text-decoration:none" href="{{ route('laporan-bulanan.preview-output', ['book'=>'buku-daftar-legalisasi','mode'=>'pdf']) }}">PDF</a><a data-m12-action="cetak" data-report-preview class="op-btn" target="_blank" rel="noopener" style="text-decoration:none" href="{{ route('laporan-bulanan.preview-output', ['book'=>'buku-daftar-legalisasi','mode'=>'cetak']) }}">Cetak</a></div></td></tr>
<tr data-report-row data-kind="Notaris"><td data-number>6</td><td data-name>Buku Daftar Warmeking</td><td>Notaris</td><td>&mdash;</td><td><div class="op-actions"><a data-m12-action="preview" class="op-btn" data-report-preview style="text-decoration:none" href="{{ route('laporan-bulanan.notaris.buku-daftar-warmeking') }}">Preview</a><a data-m12-action="pdf" data-report-preview class="op-btn" target="_blank" rel="noopener" style="text-decoration:none" href="{{ route('laporan-bulanan.preview-output', ['book'=>'buku-daftar-warmeking','mode'=>'pdf']) }}">PDF</a><a data-m12-action="cetak" data-report-preview class="op-btn" target="_blank" rel="noopener" style="text-decoration:none" href="{{ route('laporan-bulanan.preview-output', ['book'=>'buku-daftar-warmeking','mode'=>'cetak']) }}">Cetak</a></div></td></tr>
<tr data-report-row data-kind="Notaris"><td data-number>7</td><td data-name>Buku Daftar Protes</td><td>Notaris</td><td>&mdash;</td><td><div class="op-actions"><a data-m12-action="preview" class="op-btn" data-report-preview style="text-decoration:none" href="{{ route('laporan-bulanan.notaris.buku-daftar-protes') }}">Preview</a><a data-m12-action="pdf" data-report-preview class="op-btn" target="_blank" rel="noopener" style="text-decoration:none" href="{{ route('laporan-bulanan.preview-output', ['book'=>'buku-daftar-protes','mode'=>'pdf']) }}">PDF</a><a data-m12-action="cetak" data-report-preview class="op-btn" target="_blank" rel="noopener" style="text-decoration:none" href="{{ route('laporan-bulanan.preview-output', ['book'=>'buku-daftar-protes','mode'=>'cetak']) }}">Cetak</a></div></td></tr>
<tr data-report-row data-kind="Notaris"><td data-number>8</td><td data-name>Copi Collationne</td><td>Notaris</td><td>&mdash;</td><td><div class="op-actions"><a data-m12-action="preview" class="op-btn" data-report-preview style="text-decoration:none" href="{{ route('laporan-bulanan.notaris.copi-collantionne') }}">Preview</a><a data-m12-action="pdf" data-report-preview class="op-btn" target="_blank" rel="noopener" style="text-decoration:none" href="{{ route('laporan-bulanan.preview-output', ['book'=>'copi-collantionne','mode'=>'pdf']) }}">PDF</a><a data-m12-action="cetak" data-report-preview class="op-btn" target="_blank" rel="noopener" style="text-decoration:none" href="{{ route('laporan-bulanan.preview-output', ['book'=>'copi-collantionne','mode'=>'cetak']) }}">Cetak</a></div></td></tr>
<tr data-report-row data-kind="Notaris"><td data-number>9</td><td data-name>Klapper Buku Daftar Akta Notaris</td><td>Notaris</td><td>&mdash;</td><td><div class="op-actions"><a data-m12-action="preview" class="op-btn" data-report-preview style="text-decoration:none" href="{{ route('laporan-bulanan.notaris.klapper-buku-daftar-akta-notaris') }}">Preview</a><a data-m12-action="pdf" data-report-preview class="op-btn" target="_blank" rel="noopener" style="text-decoration:none" href="{{ route('laporan-bulanan.preview-output', ['book'=>'klapper-buku-daftar-akta-notaris','mode'=>'pdf']) }}">PDF</a><a data-m12-action="cetak" data-report-preview class="op-btn" target="_blank" rel="noopener" style="text-decoration:none" href="{{ route('laporan-bulanan.preview-output', ['book'=>'klapper-buku-daftar-akta-notaris','mode'=>'cetak']) }}">Cetak</a></div></td></tr>
<tr data-report-row data-kind="Notaris"><td data-number>10</td><td data-name>Klapper Buku Daftar Legalisasi</td><td>Notaris</td><td>&mdash;</td><td><div class="op-actions"><a data-m12-action="preview" class="op-btn" data-report-preview style="text-decoration:none" href="{{ route('laporan-bulanan.notaris.klapper-legalisasi') }}">Preview</a><a data-m12-action="pdf" data-report-preview class="op-btn" target="_blank" rel="noopener" style="text-decoration:none" href="{{ route('laporan-bulanan.preview-output', ['book'=>'klapper-legalisasi','mode'=>'pdf']) }}">PDF</a><a data-m12-action="cetak" data-report-preview class="op-btn" target="_blank" rel="noopener" style="text-decoration:none" href="{{ route('laporan-bulanan.preview-output', ['book'=>'klapper-legalisasi','mode'=>'cetak']) }}">Cetak</a></div></td></tr>
<tr data-report-row data-kind="Notaris"><td data-number>11</td><td data-name>Laporan Bulanan Akta Notaris</td><td>Notaris</td><td>&mdash;</td><td><div class="op-actions"><a data-m12-action="preview" class="op-btn" data-report-preview style="text-decoration:none" href="{{ route('laporan-bulanan.notaris.akta-notaris') }}">Preview</a><a data-m12-action="pdf" data-report-preview class="op-btn" target="_blank" rel="noopener" style="text-decoration:none" href="{{ route('laporan-bulanan.preview-output', ['book'=>'akta-notaris','mode'=>'pdf']) }}">PDF</a><a data-m12-action="cetak" data-report-preview class="op-btn" target="_blank" rel="noopener" style="text-decoration:none" href="{{ route('laporan-bulanan.preview-output', ['book'=>'akta-notaris','mode'=>'cetak']) }}">Cetak</a></div></td></tr>
<tr data-report-row data-kind="Notaris"><td data-number>12</td><td data-name>Laporan Bulanan Wasiat</td><td>Notaris</td><td>&mdash;</td><td><div class="op-actions"><a data-m12-action="preview" class="op-btn" data-report-preview style="text-decoration:none" href="{{ route('laporan-bulanan.notaris.wasiat') }}">Preview</a><a data-m12-action="pdf" data-report-preview class="op-btn" target="_blank" rel="noopener" style="text-decoration:none" href="{{ route('laporan-bulanan.preview-output', ['book'=>'wasiat','mode'=>'pdf']) }}">PDF</a><a data-m12-action="cetak" data-report-preview class="op-btn" target="_blank" rel="noopener" style="text-decoration:none" href="{{ route('laporan-bulanan.preview-output', ['book'=>'wasiat','mode'=>'cetak']) }}">Cetak</a></div></td></tr>
<tr data-report-row data-kind="Notaris"><td data-number>13</td><td data-name>Buku Daftar Keterangan Waris</td><td>Notaris</td><td>&mdash;</td><td><div class="op-actions"><a data-m12-action="preview" class="op-btn" data-report-preview style="text-decoration:none" href="{{ route('laporan-bulanan.notaris.buku-daftar-keterangan-waris') }}">Preview</a><a data-m12-action="pdf" data-report-preview class="op-btn" target="_blank" rel="noopener" style="text-decoration:none" href="{{ route('laporan-bulanan.preview-output', ['book'=>'buku-daftar-keterangan-waris','mode'=>'pdf']) }}">PDF</a><a data-m12-action="cetak" data-report-preview class="op-btn" target="_blank" rel="noopener" style="text-decoration:none" href="{{ route('laporan-bulanan.preview-output', ['book'=>'buku-daftar-keterangan-waris','mode'=>'cetak']) }}">Cetak</a></div></td></tr>
<tr data-report-row data-kind="PPAT"><td data-number>14</td><td data-name>Buku Daftar Akta PPAT</td><td>PPAT</td><td>&mdash;</td><td><div class="op-actions"><a data-m12-action="preview" class="op-btn" data-report-preview style="text-decoration:none" href="{{ route('laporan-bulanan.ppat.buku-daftar-akta') }}">Preview</a><a data-m12-action="pdf" data-report-preview class="op-btn" target="_blank" rel="noopener" style="text-decoration:none" href="{{ route('laporan-bulanan.preview-output', ['book'=>'buku-daftar-akta-ppat','mode'=>'pdf']) }}">PDF</a><a data-m12-action="cetak" data-report-preview class="op-btn" target="_blank" rel="noopener" style="text-decoration:none" href="{{ route('laporan-bulanan.preview-output', ['book'=>'buku-daftar-akta-ppat','mode'=>'cetak']) }}">Cetak</a></div></td></tr>
<tr data-report-row data-kind="PPAT"><td data-number>15</td><td data-name>Laporan Bulanan Akta PPAT</td><td>PPAT</td><td>&mdash;</td><td><div class="op-actions"><a data-m12-action="preview" class="op-btn" data-report-preview style="text-decoration:none" href="{{ route('laporan-bulanan.ppat.akta-ppat') }}">Preview</a><a data-m12-action="pdf" data-report-preview class="op-btn" target="_blank" rel="noopener" style="text-decoration:none" href="{{ route('laporan-bulanan.preview-output', ['book'=>'akta-ppat','mode'=>'pdf']) }}">PDF</a><a data-m12-action="cetak" data-report-preview class="op-btn" target="_blank" rel="noopener" style="text-decoration:none" href="{{ route('laporan-bulanan.preview-output', ['book'=>'akta-ppat','mode'=>'cetak']) }}">Cetak</a></div></td></tr>
<tr data-report-empty hidden><td colspan="5" class="op-empty">Tidak ada buku atau laporan yang cocok.</td></tr></tbody></table></div><div class="op-page"><span data-report-count aria-live="polite"></span></div></div></section>
<script>
(()=>{const root=document.getElementById('m1202r1b1');if(!root)return;
const q=root.querySelector('[data-report-search]'),k=root.querySelector('[data-report-kind]'),m=root.querySelector('[data-report-month]'),y=root.querySelector('[data-report-year]');
const initial=new URLSearchParams(window.location.search);
function validOption(select,value){return Array.from(select.options).some(o=>o.value===value)?value:'';}
m.value=validOption(m,initial.get('bulan')||'');y.value=validOption(y,initial.get('tahun')||'');
const links=Array.from(root.querySelectorAll('[data-report-preview]')).map(a=>({a,base:a.href}));
function syncPeriod(){
 links.forEach(({a,base})=>{const url=new URL(base);if(m.value)url.searchParams.set('bulan',m.value);if(y.value)url.searchParams.set('tahun',y.value);a.href=url.href;});
 const url=new URL(window.location.href);url.searchParams.delete('bulan');url.searchParams.delete('tahun');if(m.value)url.searchParams.set('bulan',m.value);if(y.value)url.searchParams.set('tahun',y.value);window.history.replaceState(window.history.state,'',url.href);
}
function filter(){syncPeriod();let n=0;
root.querySelectorAll('[data-report-row]').forEach(r=>{r.hidden=!(r.querySelector('[data-name]').textContent.toLowerCase().includes(q.value.trim().toLowerCase())&&(!k.value||r.dataset.kind===k.value));if(!r.hidden)r.querySelector('[data-number]').textContent=++n;});
root.querySelector('[data-report-empty]').hidden=n!==0;root.querySelector('[data-report-count]').textContent=`Menampilkan ${n} dari 15 buku dan laporan.`;
document.getElementById('m12-period-summary').textContent='Periode: '+(m.value?m.options[m.selectedIndex].text:'Semua bulan')+' / '+(y.value||'Semua tahun');
root.querySelector('[data-period-note]').textContent='Periode diteruskan ke tautan Preview; data laporan belum terintegrasi.';}
q.addEventListener('input',filter);k.addEventListener('change',filter);m.addEventListener('change',filter);y.addEventListener('change',filter);root.querySelector('[data-report-reset]').addEventListener('click',()=>{q.value='';k.value='';m.value='';y.value='';filter();});filter();})();
</script>
@endsection
