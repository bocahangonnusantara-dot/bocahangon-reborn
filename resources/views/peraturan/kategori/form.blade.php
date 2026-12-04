@extends('layouts.app')
@section('title', 'Kategori Peraturan')
@section('page-title', 'Kategori Peraturan')
@section('content')
<div class="en-home en-reference-peraturan">
<section class="en-home-card"><h3>{{ $item->exists ? 'Edit Kategori' : 'Tambah Kategori' }}</h3>
<form class="pk-form" method="POST" action="{{ $item->exists ? route('peraturan.kategori.update',$item) : route('peraturan.kategori.store') }}">
@csrf
@if($item->exists) @method('PUT') @endif
@if($errors->any())<div role="alert" class="pk-error">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
<label>Nama Kategori<input name="nama" required maxlength="150" value="{{ old('nama',$item->nama) }}"></label>
<label>Deskripsi<textarea name="deskripsi" maxlength="2000" rows="4">{{ old('deskripsi',$item->deskripsi) }}</textarea></label>
<label>Urutan<input type="number" name="urutan" min="0" max="999999" required value="{{ old('urutan',$item->urutan) }}"></label>
<label>Status<select name="aktif"><option value="1" @selected((string)old('aktif',(int)$item->aktif)==='1')>Aktif</option><option value="0" @selected((string)old('aktif',(int)$item->aktif)==='0')>Nonaktif</option></select></label>
<div class="en-home-heading"><a href="{{ route('peraturan.kategori') }}">Batal</a><button class="pk-button" type="submit">{{ $item->exists ? 'Simpan Perubahan' : 'Simpan' }}</button></div></form></section></div>@endsection
