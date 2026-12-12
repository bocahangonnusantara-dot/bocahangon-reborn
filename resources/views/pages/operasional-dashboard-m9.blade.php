@php
$opConfig = [
 'proses' => ['Proses', ['Total Pekerjaan','Belum Dimulai','Dalam Proses','Selesai'], ['Pemeriksaan Kelengkapan Berkas'], ['Jenis Proses','Nomor dan Tanggal Akta']],
 'pendaftaran' => ['Pendaftaran', ['Total Pekerjaan','Belum Daftar','Terdaftar','Selesai'], ['Hasil Pendaftaran'], ['Instansi','Nomor Berkas','Tanggal Pendaftaran']],
 'monitoring' => ['Monitoring', ['Dalam Proses','Kekurangan Berkas','Terkendala','Selesai'], ['Target dan Tenggat Waktu','Penugasan dan Kinerja','Permasalahan Hukum dan Pemeriksaan'], ['Instansi','Nomor Berkas','Pengecekan Terakhir','Pengecekan Berikutnya']],
][$opModule];
$opColumns = array_merge(['No.','Nomor Order','Nama Klien','Jenis Layanan'], $opConfig[3], ['Penanggung Jawab','Target Penyelesaian','Progres (%)','Status','Aksi']);
@endphp
@if($opPart === 'top')
<style>
.op-dashboard{color:#1e2945;margin:0 0 24px;font-size:14px}.op-dashboard *{box-sizing:border-box}.op-head{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:16px}.op-dashboard h2{font-size:22px;font-weight:700;margin:0}.op-dashboard p{color:#64748b;margin:6px 0}.op-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(175px,1fr));gap:14px}.op-card,.op-panel{background:#fff;border:1px solid #dce2eb;border-radius:12px;padding:18px}.op-number{font-size:28px;font-weight:700;margin-top:10px}.op-btn{background:#2d395e;color:white;border:0;border-radius:7px;padding:10px 15px;font-weight:600}.op-dashboard button:disabled{opacity:.55;cursor:not-allowed}.op-toolbar{display:flex;gap:10px;flex-wrap:wrap;margin:16px 0}.op-toolbar input,.op-toolbar select{border:1px solid #cbd5e1;border-radius:7px;padding:10px;background:white;color:#1e2945}.op-toolbar input{flex:1;min-width:180px}.op-scroll{overflow-x:auto}.op-table{border-collapse:collapse;width:100%;min-width:1100px}.op-table th,.op-table td{padding:12px;border-bottom:1px solid #e2e8f0;text-align:left;white-space:nowrap}.op-table th{background:#f1f5f9;font-size:12px}.op-table .op-empty{text-align:center;white-space:normal;padding:32px;color:#64748b}.op-actions{display:flex;gap:5px;flex-wrap:wrap}.op-actions button,.op-page button{border:1px solid #cbd5e1;border-radius:5px;background:#fff;padding:6px 9px;color:#334155}.op-page{display:flex;justify-content:space-between;align-items:center;gap:8px;margin-top:15px}.op-progress{height:7px;background:#e2e8f0;border-radius:8px;overflow:hidden}.op-progress span{display:block;height:100%;background:#526a9b}.op-pending{font-size:12px;color:#64748b}.op-extra{margin-top:16px}
</style>
<section class="op-dashboard" aria-label="Ringkasan operasional">
<div class="op-head"><div><h2>Dashboard {{ $opConfig[0] }}</h2><p>Ringkasan dan pengelolaan pekerjaan kantor.</p></div>
</div>
<div class="op-grid">
@foreach($opConfig[1] as $stat)<div class="op-card"><div>{{ $stat }}</div><div class="op-number">—</div><span class="op-pending">Belum terintegrasi</span></div>
@endforeach
</div>
</section>
@else
<section class="op-dashboard" data-op-dashboard>
<div class="op-extra"><h2>Fitur Pengembangan</h2><p>Diaktifkan secara bertahap.</p><div class="op-grid">
@foreach($opConfig[2] as $extra)<div class="op-card"><strong>{{ $extra }}</strong><p>Belum aktif</p></div>
@endforeach
</div></div>
<div class="op-panel" style="margin-top:20px"><div class="op-head"><div><h2>Daftar {{ $opConfig[0] }}</h2><p>Data pekerjaan akan tersedia setelah integrasi backend.</p></div>
@if($opModule === 'pendaftaran')<a class="op-btn" href="{{ route('pendaftaran.index', ['panel' => 'buat']) }}">+ Buat Pendaftaran</a>
@elseif($opModule === 'monitoring')
<a class="op-btn" href="{{ route('monitoring.index', ['panel' => 'buat']) }}">+ Buat Monitoring</a>
@endif
</div>
<div class="op-toolbar"><input type="search" data-op-search aria-label="Live Search" placeholder="{{ $opModule === 'pendaftaran' ? 'Cari nomor order, klien, layanan, instansi...' : 'Cari nomor order, klien, layanan...' }}" autocomplete="off"><select data-op-status aria-label="Filter status"><option value="">Semua Status</option>
@foreach(($opModule === 'monitoring' ? ['Belum Dimulai','Dalam Proses','Kekurangan Berkas','Menunggu Klien','Menunggu Instansi','Terkendala','Ditangguhkan','Selesai','Dibatalkan'] : array_slice($opConfig[1], 1)) as $status)<option>{{ $status }}</option>
@endforeach
</select><button type="button" data-op-reset class="op-btn">Reset</button></div>
<div class="op-scroll"><table class="op-table"><thead><tr>
@foreach($opColumns as $column)<th scope="col">{{ $column }}</th>
@endforeach
</tr></thead><tbody><tr data-op-empty><td colspan="{{ count($opColumns) }}" class="op-empty">Belum ada sumber data terintegrasi.</td></tr></tbody></table></div>
<div class="op-page"><span data-op-count aria-live="polite">0 data ditampilkan</span><div><button type="button" disabled>Sebelumnya</button> <button type="button" disabled>Berikutnya</button></div></div>
<div style="margin-top:16px"><p>{{ in_array($opModule, ['pendaftaran','monitoring'], true) ? 'Pratinjau navigasi aksi (tanpa pekerjaan):' : 'Standar aksi per pekerjaan (pratinjau):' }}</p><div class="op-actions">
@foreach(['Detail','Edit','Lanjutkan','Riwayat'] as $action)
@if($opModule === 'pendaftaran')<a style="border:1px solid #cbd5e1;border-radius:5px;padding:6px 9px;color:#334155" href="{{ route('pendaftaran.index', ['panel' => strtolower($action)]) }}">{{ $action }}</a>
@elseif($opModule === 'monitoring')
<a style="border:1px solid #cbd5e1;border-radius:5px;padding:6px 9px;color:#334155" href="{{ route('monitoring.index', ['panel' => strtolower($action)]) }}">{{ $action }}</a>
@else
<button type="button" disabled>{{ $action }}</button>
@endif
@endforeach
</div><p class="op-pending">Aksi akan muncul pada setiap baris setelah data terintegrasi.</p></div>
<template data-op-row-template><tr data-op-row data-status="">
@foreach($opColumns as $column)<td>
@if($column === 'Aksi')<div class="op-actions">
@foreach(['Detail','Edit','Lanjutkan','Riwayat'] as $action)<button type="button" disabled>{{ $action }}</button>
@endforeach
</div>
@elseif($column === 'Progres (%)')<span data-op-progress>—</span><div class="op-progress"><span style="width:0%"></span></div>
@else
<span data-op-field="{{ $column }}"></span>
@endif
</td>
@endforeach
</tr></template>
</div></section>
<script>
(()=>{const root=document.currentScript.previousElementSibling;if(!root||!root.matches('[data-op-dashboard]'))return;const search=root.querySelector('[data-op-search]'),status=root.querySelector('[data-op-status]'),empty=root.querySelector('[data-op-empty]'),count=root.querySelector('[data-op-count]');function filter(){const q=search.value.trim().toLocaleLowerCase();let n=0;root.querySelectorAll('tbody [data-op-row]').forEach(row=>{const show=row.textContent.toLocaleLowerCase().includes(q)&&(!status.value||row.dataset.status===status.value);row.hidden=!show;if(show)n++;});empty.hidden=n>0;count.textContent=n+' data ditampilkan';}search.addEventListener('input',filter);status.addEventListener('change',filter);root.querySelector('[data-op-reset]').addEventListener('click',()=>{search.value='';status.value='';filter();});filter();})();
</script>
@endif
