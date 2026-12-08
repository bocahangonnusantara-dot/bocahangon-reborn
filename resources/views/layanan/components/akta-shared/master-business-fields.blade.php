@php
    $businessId = (int) $descriptor['layanan_id'];
    $businessCategory = config('master-akta-registry')[$businessId]['kategori_id'];
    $businessType = match(true) {
        in_array($businessCategory,[24,25],true) => 'pt',
        $businessCategory === 21 => 'yayasan',
        $businessCategory === 22 => 'perkumpulan',
        in_array($businessCategory,range(26,32),true) => 'koperasi',
        $businessCategory === 33 => 'cv',
        $businessCategory === 34 => 'firma',
        $businessCategory === 35 => 'perdata',
        default => 'unknown',
    };
@endphp
<div class="m7-business" data-business="{{ $section['key'] }}" data-type="{{ $businessType }}">
@if($businessType === 'unknown')
<p>Jenis badan belum dipetakan.</p>
@elseif($section['key'] === 'identitas_entitas')
<div class="m7-fields">
<label>Nama badan usaha / badan hukum<input type="text" maxlength="255"></label>
<label>Provinsi kedudukan<select data-b-province><option value="">Pilih provinsi</option></select></label>
<label>Kabupaten / Kota<select data-b-regency disabled><option value="">Pilih kabupaten / kota</option></select></label>
<label>Jangka waktu<select data-b-duration><option value="unlimited">Tidak terbatas</option><option value="limited">Terbatas</option></select></label>
<label data-b-years-label hidden>Jangka waktu (tahun)<input data-b-years type="number" min="1" max="999" disabled></label>
</div><p data-b-status role="status"></p>
@elseif(in_array($section['key'],['kegiatan_usaha','tujuan_kegiatan'],true))
@if(in_array($businessType,['yayasan','perkumpulan'],true))
<div class="m7-fields"><label>Tujuan dan kegiatan<textarea rows="4"></textarea></label></div>
@else
@include('layanan.components.akta-shared.kbli-picker')
@endif
@elseif($section['key'] === 'permodalan')
<div class="m7-fields">
<label>Modal dasar (Rp)<input data-b-cap inputmode="numeric"></label>
<label>Nominal per saham (Rp)<input data-b-unit inputmode="numeric"></label>
<label>Modal disetor (Rp)<input data-b-paid inputmode="numeric"></label>
<label>Jumlah saham dasar<input data-b-total readonly></label>
<label>Jumlah saham disetor<input data-b-paid-shares readonly></label>
<label>Persentase disetor<input data-b-percent readonly></label>
</div><p data-b-status role="status"></p>
@elseif($section['key'] === 'kekayaan_penyertaan')
<div class="m7-fields"><label>{{ $businessType === 'yayasan' ? 'Kekayaan awal yang dipisahkan (Rp)' : ($businessType === 'koperasi' ? 'Modal awal (Rp)' : 'Penyertaan awal (Rp)') }}<input data-b-money inputmode="numeric"></label><label>Rincian sumber dan bentuk kekayaan / penyertaan<textarea rows="4"></textarea></label></div>
@elseif(in_array($section['key'],['pemegang_saham','susunan_saham','pendiri_anggota_sekutu','direksi_komisaris','organ_entitas'],true))
@php
    $isShare = in_array($section['key'],['pemegang_saham','susunan_saham'],true);
    $isOrgan = in_array($section['key'],['direksi_komisaris','organ_entitas'],true);
    $roles = $isOrgan ? match($businessType) {
        'pt'=>['Presiden Direktur','Wakil Presiden Direktur','Direktur Utama','Wakil Direktur Utama','Direktur Independen','Direktur','Wakil Direktur','Presiden Komisaris','Wakil Presiden Komisaris','Komisaris Utama','Wakil Komisaris Utama','Komisaris Independen','Komisaris','Wakil Komisaris'],
        'yayasan'=>['Pembina','Ketua Pengurus','Sekretaris','Bendahara','Pengurus','Pengawas'],
        'koperasi','perkumpulan'=>['Ketua','Sekretaris','Bendahara','Pengurus','Pengawas'],
        'cv'=>['Sekutu aktif / komplementer'],
        default=>['Sekutu pengurus'],
    } : ($isShare ? ['Perorangan','Badan hukum'] : match($businessType) {'cv'=>['Sekutu aktif / komplementer','Sekutu pasif / komanditer'],'firma','perdata'=>['Sekutu'],'koperasi'=>['Pendiri / anggota'],default=>['Pendiri']});
@endphp
<div data-b-rows></div>
<template data-b-template><div class="m7-b-row"><div class="m7-fields"><label>Nama<input data-b-name type="text" maxlength="255"></label><label>{{ $isOrgan ? 'Jabatan' : 'Kapasitas' }}<select data-b-role>@foreach($roles as $role)<option>{{ $role }}</option>@endforeach</select></label>
@if($isShare)<label>Jumlah saham<input data-b-shares inputmode="numeric"></label><label>Nominal (Rp)<input data-b-share-value readonly></label><label>Persentase dari total saham tercatat<input data-d1-percent readonly></label>
@elseif(!$isOrgan && in_array($businessType,['cv','firma','perdata','koperasi'],true))<label>Penyertaan / simpanan (Rp)<input data-b-money inputmode="numeric"></label>@endif
</div><button type="button" data-b-remove>Hapus baris</button></div></template>
<button type="button" data-b-add>+ Tambah {{ $isOrgan ? 'pengurus' : ($isShare ? 'pemegang saham' : 'pendiri / anggota / sekutu') }}</button><p data-b-status role="status"></p>
@endif
</div>
