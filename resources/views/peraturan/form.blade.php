@extends('layouts.app')
@section('title','Peraturan')
@section('page-title','Peraturan')
@section('content')
<div class="en-home en-reference-peraturan"><section class="en-home-hero"><div><h2>{{ $item->exists ? 'Edit Peraturan' : 'Tambah Peraturan' }}</h2><p>Identitas dan referensi peraturan.</p></div></section>
<form class="pr-form" method="POST" enctype="multipart/form-data" action="{{ $item->exists ? route('peraturan.update',$item) : route('peraturan.store') }}">
@csrf
@if($item->exists) @method('PUT') @endif
@if($errors->any())<div class="pk-error" role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
<section class="en-home-card"><h3>1. Identitas Peraturan</h3><div class="pr-grid">
<label>Jenis Peraturan *<select name="jenis_peraturan" required><option value="">Pilih jenis</option>@foreach($jenis as $j)<option value="{{ $j }}" @selected(old('jenis_peraturan',$item->jenis_peraturan)===$j)>{{ $j }}</option>@endforeach</select></label>
<label>Nomor *<input name="nomor" type="text" required maxlength="100" value="{{ old('nomor',$item->nomor) }}"></label>
<label>Tahun *<input name="tahun" type="number" required min="1" max="9999" value="{{ old('tahun',$item->tahun) }}"></label>
<label>Instansi Penerbit *<input name="instansi_penerbit" type="text" required maxlength="150" value="{{ old('instansi_penerbit',$item->instansi_penerbit) }}"></label>
</div><label>Judul / Tentang *<textarea name="judul" required maxlength="500" rows="3">{{ old('judul',$item->judul) }}</textarea></label></section>
<section class="en-home-card"><h3>2. Kategori Peraturan *</h3><p>Pilih minimal satu kategori. Kategori nonaktif yang sudah terkait boleh dipertahankan.</p><div class="pr-grid">@foreach($kategori as $k)<label class="pr-check"><input type="checkbox" name="kategori[]" value="{{ $k->id }}" @checked(in_array($k->id,(array)old('kategori',$selected)))> {{ $k->nama }} {{ $k->aktif ? '' : '(Nonaktif)' }}</label>@endforeach</div></section>
<section class="en-home-card"><h3>3. Dokumen PDF</h3>
@if($item->pdf_path)<p><a target="_blank" rel="noopener" href="{{ route('peraturan.pdf',$item) }}">Baca PDF saat ini</a> — kosongkan untuk mempertahankan file.</p>@endif
<label>File PDF {{ $item->pdf_path ? '(opsional)' : '*' }}<input type="file" name="pdf" accept="application/pdf,.pdf" @if(!$item->pdf_path) required @endif></label><small>Maksimal 20 MB (bergantung batas upload server).</small>
<label>URL Sumber (opsional)<input type="url" name="url_sumber" maxlength="2048" value="{{ old('url_sumber',$item->url_sumber) }}"></label>
<label>Kata Kunci (opsional)<input name="kata_kunci" maxlength="2000" value="{{ old('kata_kunci',$item->kata_kunci) }}"></label></section>
<div class="en-home-heading"><a href="{{ route('peraturan') }}">Batal</a><button class="pk-button" type="submit">{{ $item->exists ? 'Simpan Perubahan' : 'Simpan Peraturan' }}</button></div></form></div>
@endsection
