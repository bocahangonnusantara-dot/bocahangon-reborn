@extends('layouts.app')
@section('title', 'Link')
@section('page-title', 'Link')
@section('content')
<div class="en-home en-reference en-reference-link">
<section class="en-home-card"><h3>{{ $item->exists ? 'Edit Link' : 'Tambah Link' }}</h3><form class="lk-form" method="POST" action="{{ $item->exists ? route('link.update',$item->id) : route('link.store') }}">@csrf @if($item->exists) @method('PUT') @endif
@foreach($errors->all() as $error)<p class="lk-error">{{ $error }}</p>@endforeach
<label>Nama Website *<input name="nama" required maxlength="150" value="{{ old('nama',$item->nama) }}"></label><label>Alamat Website *<input type="url" name="url" required maxlength="2048" value="{{ old('url',$item->url) }}" placeholder="https://..."></label><label>Kategori *<select name="kategori_id" required><option value="">Pilih kategori</option>@foreach($kategori as $k)<option value="{{ $k->id }}" @selected(old('kategori_id',$item->kategori_id)==$k->id)>{{ $k->nama }}</option>@endforeach</select></label><label>Deskripsi<textarea name="deskripsi" maxlength="1000">{{ old('deskripsi',$item->deskripsi) }}</textarea></label><div class="lk-tools"><a href="{{ route('link') }}">Batal</a><button type="submit">Simpan Link</button></div></form></section>
</div>
@endsection
